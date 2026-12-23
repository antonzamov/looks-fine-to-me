<?php

require __DIR__ . '/../../lab/shop.php';

$invoice = db()->prepare('SELECT * FROM invoices WHERE id = ? AND customer_id = ?');
$invoice->execute([(int) $_GET['id'], customer_id()]);

// The same reply for "does not exist" and "is not yours": the difference would
// tell a stranger which numbers are real.
answer($invoice->fetch() ?: refuse(404, 'Invoice not found'));
