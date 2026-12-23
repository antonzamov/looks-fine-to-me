<?php

declare(strict_types=1);

namespace Lab;

/** Somebody with a browser who looks at one page of the shop. */
final class Visitor
{
    public const ANNA = 1;
    public const BEN = 2;

    private readonly \CurlShareHandle $cookies;

    /** @param non-empty-list<string> $servers the same shop on several ports, for requests at the same moment */
    public function __construct(
        private readonly array $servers,
        private readonly string $page,
        private readonly string $database,
    ) {
        $this->cookies = curl_share_init();
        curl_share_setopt($this->cookies, CURLSHOPT_SHARE, CURL_LOCK_DATA_COOKIE);
    }

    public function logInAs(int $customer): void
    {
        $this->open("/lab/login.php?id=$customer");
    }

    /** @param array<string, mixed> $query */
    public function get(array $query = []): Response
    {
        return $this->open($this->page . '?' . http_build_query($query));
    }

    /**
     * @param array<string, mixed>|string $body    form fields, or a body of any other type
     * @param list<string>                $headers
     */
    public function post(array|string $body, array $headers = []): Response
    {
        return $this->send($this->request($this->page, $this->form($body), $headers));
    }

    public function upload(string $field, string $content, string $type, string $name): Response
    {
        return $this->send($this->request($this->page, [$field => new \CURLStringFile($content, $name, $type)]));
    }

    /** Opens another address of the shop, relative to the page if it does not start with a slash. */
    public function open(string $path): Response
    {
        return $this->send($this->request(str_starts_with($path, '/') ? $path : dirname($this->page) . '/' . $path));
    }

    /**
     * Sends the same form several times at the same moment.
     *
     * @param array<string, mixed> $fields
     *
     * @return list<Response>
     */
    public function postAtOnce(array $fields, int $times): array
    {
        $multi = curl_multi_init();
        $requests = [];
        for ($i = 0; $i < $times; $i++) {
            $requests[] = $request = $this->request($this->page, $this->form($fields), server: $i);
            curl_multi_add_handle($multi, $request);
        }

        do {
            curl_multi_exec($multi, $running);
            curl_multi_select($multi, 0.1);
        } while ($running > 0);

        return array_map(
            fn(\CurlHandle $request) => $this->response($request, (string) curl_multi_getcontent($request)),
            $requests,
        );
    }

    /** The last mail to this address. */
    public function mailTo(string $address): string
    {
        $mail = (new \PDO('sqlite:' . $this->database))->prepare('SELECT body FROM mails WHERE recipient = ? ORDER BY rowid DESC');
        $mail->execute([$address]);

        return (string) $mail->fetchColumn();
    }

    /** @param array<string, mixed>|string $body */
    private function form(array|string $body): string
    {
        return is_array($body) ? http_build_query($body) : $body;
    }

    /**
     * @param string|array<string, mixed>|null $body
     * @param list<string>                     $headers
     */
    private function request(string $path, string|array|null $body = null, array $headers = [], int $server = 0): \CurlHandle
    {
        $request = curl_init($this->servers[$server % count($this->servers)] . $path);
        curl_setopt_array($request, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_PROXY => '',
            CURLOPT_COOKIEFILE => '', // turns cookies on
            CURLOPT_SHARE => $this->cookies,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($body !== null) {
            curl_setopt($request, CURLOPT_POSTFIELDS, $body);
        }

        return $request;
    }

    private function send(\CurlHandle $request): Response
    {
        return $this->response($request, (string) curl_exec($request));
    }

    private function response(\CurlHandle $request, string $body): Response
    {
        $status = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
        if ($status === 0 || $status === 500) {
            // Neither an attack nor a repair may work only because a page has crashed.
            throw new \RuntimeException("$this->page has crashed: " . curl_error($request));
        }

        return new Response($status, $body);
    }
}
