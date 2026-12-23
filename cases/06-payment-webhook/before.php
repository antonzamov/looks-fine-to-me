<?php

require __DIR__ . '/../../lab/shop.php';

const WEBHOOK_TOKEN = 'whsec_7f3a91c5e0b24d68';

$event = json_decode(file_get_contents('php://input'), true);

// Verify that the request comes from the payment provider
if (empty($event['token']) || $event['token'] != WEBHOOK_TOKEN) {
    refuse(401, 'Invalid token');
}

$order = db()->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
$order->execute([$event['order_id']]);

answer(['order' => $event['order_id'], 'status' => 'paid']);
