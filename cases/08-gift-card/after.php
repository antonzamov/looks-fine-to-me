<?php

require __DIR__ . '/../../lab/shop.php';

$amount = 5000;

// Checking and paying are one statement, so nobody can get in between.
$payment = db()->prepare('UPDATE gift_cards SET balance = balance - :amount WHERE code = :code AND balance >= :amount');
$payment->execute(['amount' => $amount, 'code' => $_POST['code']]);
if ($payment->rowCount() !== 1) {
    refuse(402, 'There is not enough money on this card');
}

try {
    reserve_goods();
    db()->prepare("INSERT INTO orders (customer_id, status, total, address) VALUES (2, 'paid', ?, '')")->execute([$amount]);
} catch (Throwable $e) {
    db()->prepare('UPDATE gift_cards SET balance = balance + ? WHERE code = ?')->execute([$amount, $_POST['code']]);

    throw $e;
}

answer(['order' => (int) db()->lastInsertId()]);
