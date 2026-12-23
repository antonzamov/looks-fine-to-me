<?php

declare(strict_types=1);

namespace Lab;

/** A fresh copy of the shop with a few web servers. It disappears together with the object. */
final class Lab
{
    private readonly string $folder;

    /** @var non-empty-list<string> */
    private readonly array $shops;

    /** @var list<resource> */
    private array $processes = [];

    public function __construct()
    {
        $this->folder = sys_get_temp_dir() . '/looks-fine-to-me-' . bin2hex(random_bytes(6));
        mkdir($this->folder . '/sessions', recursive: true);
        $this->copy(dirname(__DIR__) . '/lab', $this->folder . '/lab');
        $this->copy(dirname(__DIR__) . '/cases', $this->folder . '/cases');
        $this->createDatabase();

        $internet = $this->serve([$this->folder . '/lab/internet.php']);
        // Two servers, because PHP's own server answers one request at a time.
        $shop = ['-t', $this->folder];
        $env = ['LAB' => $this->folder, 'http_proxy' => $internet, 'no_proxy' => ''];
        $this->shops = [$this->serve($shop, $env), $this->serve($shop, $env)];

        array_map($this->waitFor(...), [$internet, ...$this->shops]);
    }

    public function __destruct()
    {
        foreach ($this->processes as $process) {
            proc_terminate($process);
            proc_close($process);
        }
        $this->delete($this->folder);
    }

    /** @param string $page for example "/cases/02-invoice/before.php" */
    public function visit(string $page): Visitor
    {
        return new Visitor($this->shops, $page, $this->folder . '/shop.sqlite');
    }

    private function createDatabase(): void
    {
        $db = new \PDO('sqlite:' . $this->folder . '/shop.sqlite');
        $db->exec((string) file_get_contents(__DIR__ . '/schema.sql'));

        $customers = [
            [Visitor::ANNA, 'Anna Berg', 'anna@shop.test', 'admin', 'sunflower'],
            [Visitor::BEN, 'Ben Stone', 'ben@shop.test', 'customer', 'correct horse'],
        ];
        $insert = $db->prepare('INSERT INTO customers (id, name, email, role, password_hash) VALUES (?, ?, ?, ?, ?)');
        foreach ($customers as [$id, $name, $email, $role, $password]) {
            $insert->execute([$id, $name, $email, $role, password_hash($password, PASSWORD_BCRYPT, ['cost' => 4])]);
        }
    }

    /**
     * @param list<string>          $arguments
     * @param array<string, string> $env
     *
     * @return string the address of the server
     */
    private function serve(array $arguments, array $env = []): string
    {
        $address = $this->freeAddress();
        $null = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $process = proc_open(
            // With display_errors, PHP sends a crash with the status 200.
            [PHP_BINARY, '-d', 'display_errors=0', '-d', "session.save_path={$this->folder}/sessions", '-S', $address, ...$arguments],
            [['file', $null, 'r'], ['file', $null, 'w'], ['file', $null, 'w']],
            $pipes,
            env_vars: $env + getenv(),
        );
        if ($process === false) {
            throw new \RuntimeException('Could not start a web server');
        }
        $this->processes[] = $process;

        return "http://$address";
    }

    private function waitFor(string $url): void
    {
        for ($i = 0; $i < 100; $i++) {
            $connection = @stream_socket_client(str_replace('http', 'tcp', $url), timeout: 0.1);
            if ($connection !== false) {
                fclose($connection);

                return;
            }
            usleep(50_000);
        }

        throw new \RuntimeException("$url does not answer");
    }

    private function freeAddress(): string
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0') ?: throw new \RuntimeException('No free port');
        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        return $address;
    }

    private function copy(string $from, string $to): void
    {
        mkdir($to);
        foreach ($this->namesIn($from) as $name) {
            is_dir("$from/$name") ? $this->copy("$from/$name", "$to/$name") : copy("$from/$name", "$to/$name");
        }
    }

    private function delete(string $folder): void
    {
        foreach ($this->namesIn($folder) as $name) {
            is_dir("$folder/$name") ? $this->delete("$folder/$name") : unlink("$folder/$name");
        }
        rmdir($folder);
    }

    /** @return array<string> */
    private function namesIn(string $folder): array
    {
        return array_diff(scandir($folder) ?: [], ['.', '..']);
    }
}
