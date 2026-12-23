<?php

require __DIR__ . '/../../lab/shop.php';

$total = 0;

foreach ($_POST['quantity'] as $id => $quantity) {
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);

    $product = db()->prepare('SELECT price FROM products WHERE id = ?');
    $product->execute([(int) $id]);
    $price = $product->fetchColumn();

    if ($quantity === false || $price === false) {
        refuse(422, 'Something is wrong with the cart');
    }
    $total += $price * $quantity;
}

if ($total === 0) {
    refuse(422, 'The cart is empty');
}

answer(['to_pay' => $total]);
