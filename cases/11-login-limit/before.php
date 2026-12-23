<?php

require __DIR__ . '/../../lab/shop.php';

const MAX_ATTEMPTS = 5;

// Get the real IP address, even behind a proxy
$address = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
$email = $_POST['email'];

$attempts = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE address = ? AND attempted_at > ?');
$attempts->execute([$address, time() - 900]);
if ($attempts->fetchColumn() >= MAX_ATTEMPTS) {
    refuse(429, 'Too many attempts. Please try again in 15 minutes.');
}

$customer = db()->prepare('SELECT name, password_hash FROM customers WHERE email = ?');
$customer->execute([$email]);
$found = $customer->fetch();

if (!$found || !password_verify($_POST['password'], $found['password_hash'])) {
    db()->prepare('INSERT INTO login_attempts VALUES (?, ?, ?)')->execute([$address, $email, time()]);
    refuse(401, 'Wrong email or password');
}

answer(['welcome' => $found['name']]);
