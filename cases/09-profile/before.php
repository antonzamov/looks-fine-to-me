<?php

require __DIR__ . '/../../lab/shop.php';

$customer = customer_id();

// Only accept fields that exist in the table, and never the id or the password
$columns = array_column(db()->query('PRAGMA table_info(customers)')->fetchAll(), 'name');
$changes = array_intersect_key($_POST, array_flip($columns));
unset($changes['id'], $changes['password_hash']);

foreach ($changes as $column => $value) {
    db()->prepare("UPDATE customers SET $column = ? WHERE id = ?")->execute([$value, $customer]);
}

$profile = db()->query("SELECT name, email, phone, role FROM customers WHERE id = $customer");
answer($profile->fetch());
