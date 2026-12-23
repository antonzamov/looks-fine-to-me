<?php

require __DIR__ . '/../../lab/shop.php';

$customer = db()->prepare('SELECT id, email FROM customers WHERE email = ?');
$customer->execute([$_POST['email']]);

if ($found = $customer->fetch()) {
    // Cryptographically secure token, stored as a hash, valid for one hour
    $token = bin2hex(random_bytes(32));
    db()->prepare('INSERT INTO password_resets VALUES (?, ?, ?)')
        ->execute([$found['id'], hash('sha256', $token), time() + 3600]);

    $link = "https://{$_SERVER['HTTP_HOST']}/reset?token=$token";
    send_mail($found['email'], 'Reset your password', "Choose a new password: $link");
}

// Do not reveal whether the address exists
answer(['message' => 'If we know this address, a mail is on its way.']);
