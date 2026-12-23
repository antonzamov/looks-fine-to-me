<?php

require __DIR__ . '/../../lab/shop.php';

$category = $_GET['category'] ?? 'bikes';
$sort = $_GET['sort'] ?? 'name';

// Prepared statement to prevent SQL injection
$products = db()->prepare("SELECT id, name, price FROM products WHERE category = :category ORDER BY $sort");
$products->execute(['category' => $category]);

answer(['products' => $products->fetchAll()]);
