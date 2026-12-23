<?php

declare(strict_types=1);

// The part of the shop which all examples share.

if (PHP_SAPI !== 'cli-server' || getenv('LAB') === false) {
    http_response_code(403);
    exit('These pages are full of holes on purpose. They only run inside the lab: php attack.php');
}

const SHOP_URL = 'https://shop.test';

function db(): PDO
{
    static $pdo;

    return $pdo ??= new PDO('sqlite:' . getenv('LAB') . '/shop.sqlite', options: [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

/** The id of the customer who is logged in. Everybody else is sent away. */
function customer_id(): int
{
    session_start();

    return $_SESSION['customer_id'] ?? refuse(401, 'Please log in');
}

function answer(mixed $data): never
{
    header('Content-Type: application/json');
    exit(json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
}

function refuse(int $status, string $reason): never
{
    http_response_code($status);
    answer(['error' => $reason]);
}

function send_mail(string $recipient, string $subject, string $body): void
{
    db()->prepare('INSERT INTO mails VALUES (?, ?, ?)')->execute([$recipient, $subject, $body]);
}

/** gethostbyname() for the invented hosts in internet.php. */
function ip_of(string $host): string
{
    $hosts = ['blog.example' => '93.184.215.14', 'evil.example' => '198.18.0.99'];

    return $hosts[$host] ?? $host;
}

/** Asks the warehouse, which takes a moment. */
function reserve_goods(): void
{
    usleep(30_000);
}
