<?php

require __DIR__ . '/../../lab/shop.php';

const WEBHOOK_TOKEN = 'whsec_7f3a91c5e0b24d68';

$event = json_decode(file_get_contents('php://input'), true);

// JSON can hold a true instead of a text, and true == 'any text'.
$token = $event['token'] ?? null;
if (!is_string($token) || !hash_equals(WEBHOOK_TOKEN, $token)) {
    refuse(401, 'Invalid token');
}

$order = db()->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
$order->execute([$event['order_id']]);

answer(['order' => $event['order_id'], 'status' => 'paid']);
