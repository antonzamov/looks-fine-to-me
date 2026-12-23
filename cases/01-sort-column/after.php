<?php

require __DIR__ . '/../../lab/shop.php';

const SORT_ORDERS = [
    'name' => 'name',
    'price' => 'price',
    'newest' => 'id DESC',
];

$category = $_GET['category'] ?? 'bikes';

// The visitor picks one of our own strings and never writes a part of the query.
$order = SORT_ORDERS[$_GET['sort'] ?? 'name'] ?? SORT_ORDERS['name'];

$products = db()->prepare("SELECT id, name, price FROM products WHERE category = :category ORDER BY $order");
$products->execute(['category' => $category]);

answer(['products' => $products->fetchAll()]);
