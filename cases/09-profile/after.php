<?php

require __DIR__ . '/../../lab/shop.php';

// What a customer may change is a decision, so it is written down here. A column
// which somebody adds next year stays closed until it is added to this list.
const EDITABLE = ['name', 'email', 'phone'];

$customer = customer_id();

foreach (EDITABLE as $column) {
    if (isset($_POST[$column])) {
        db()->prepare("UPDATE customers SET $column = ? WHERE id = ?")->execute([$_POST[$column], $customer]);
    }
}

$profile = db()->query("SELECT name, email, phone, role FROM customers WHERE id = $customer");
answer($profile->fetch());
