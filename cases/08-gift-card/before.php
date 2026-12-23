<?php

require __DIR__ . '/../../lab/shop.php';

$amount = 5000;

$card = db()->prepare('SELECT balance FROM gift_cards WHERE code = ?');
$card->execute([$_POST['code']]);
$balance = $card->fetchColumn();
$card->closeCursor();

// Make sure there is enough money on the card
if ($balance === false || $balance < $amount) {
    refuse(402, 'There is not enough money on this card');
}

reserve_goods();

db()->prepare('UPDATE gift_cards SET balance = ? WHERE code = ?')->execute([$balance - $amount, $_POST['code']]);
db()->prepare("INSERT INTO orders (customer_id, status, total, address) VALUES (2, 'paid', ?, '')")->execute([$amount]);

answer(['order' => (int) db()->lastInsertId()]);
