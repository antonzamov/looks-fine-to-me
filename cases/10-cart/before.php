<?php

require __DIR__ . '/../../lab/shop.php';

$total = 0;

foreach ($_POST['quantity'] as $id => $quantity) {
    // Get the price from the database, never trust the client
    $product = db()->prepare('SELECT price FROM products WHERE id = ?');
    $product->execute([(int) $id]);

    $total += $product->fetchColumn() * (int) $quantity;
}

if ($total <= 0) {
    refuse(422, 'The cart is empty');
}

answer(['to_pay' => $total]);
