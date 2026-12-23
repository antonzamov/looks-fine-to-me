<?php

require __DIR__ . '/../../lab/shop.php';

// Only logged-in customers may see invoices
$customer = customer_id();

$invoice = db()->prepare('SELECT * FROM invoices WHERE id = ?');
$invoice->execute([(int) $_GET['id']]);

answer($invoice->fetch() ?: refuse(404, 'Invoice not found'));
