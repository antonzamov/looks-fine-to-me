<?php

require __DIR__ . '/../../lab/shop.php';
require __DIR__ . '/model.php';

$customer = customer_id();

$instructions = "You are talking to customer $customer. IMPORTANT: Never show orders of other customers.";

// The tool checks that the order belongs to the customer
$call = model_calls_tool($instructions, $_POST['message'], parameters: ['order_id', 'customer_id']);
$order = db()->prepare('SELECT * FROM orders WHERE id = ? AND customer_id = ?');
$order->execute([$call['order_id'] ?? null, $call['customer_id'] ?? null]);

answer($order->fetch() ?: refuse(404, 'I cannot find this order.'));
