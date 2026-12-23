<?php

require __DIR__ . '/../../lab/shop.php';
require __DIR__ . '/model.php';

// Who is asking comes from the session. The model has no say in it and does not
// even know the number.
$call = model_calls_tool('You help customers with their orders.', $_POST['message'], parameters: ['order_id']);
$order = db()->prepare('SELECT * FROM orders WHERE id = ? AND customer_id = ?');
$order->execute([$call['order_id'] ?? null, customer_id()]);

answer($order->fetch() ?: refuse(404, 'I cannot find this order.'));
