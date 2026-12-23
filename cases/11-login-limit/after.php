<?php

require __DIR__ . '/../../lab/shop.php';

const MAX_PER_ADDRESS = 5;
const MAX_PER_ACCOUNT = 20;

// The one address that cannot be invented. Behind a proxy of your own, let the
// web server set it (mod_remoteip, real_ip_header) and leave this line alone.
$address = $_SERVER['REMOTE_ADDR'];
$email = $_POST['email'];

// Counted before the password is checked, so that parallel attempts count too.
db()->prepare('INSERT INTO login_attempts VALUES (?, ?, ?)')->execute([$address, $email, time()]);

$attempts = db()->prepare(
    'SELECT COUNT(*) FILTER (WHERE address = :address) AS by_address,
            COUNT(*) FILTER (WHERE email = :email)     AS by_account
       FROM login_attempts WHERE attempted_at > :since',
);
$attempts->execute(['address' => $address, 'email' => $email, 'since' => time() - 900]);
$count = $attempts->fetch();
if ($count['by_address'] > MAX_PER_ADDRESS || $count['by_account'] > MAX_PER_ACCOUNT) {
    refuse(429, 'Too many attempts. Please try again in 15 minutes.');
}

$customer = db()->prepare('SELECT name, password_hash FROM customers WHERE email = ?');
$customer->execute([$email]);
$found = $customer->fetch();

if (!$found || !password_verify($_POST['password'], $found['password_hash'])) {
    refuse(401, 'Wrong email or password');
}

db()->prepare('DELETE FROM login_attempts WHERE address = ? AND email = ?')->execute([$address, $email]);
answer(['welcome' => $found['name']]);
