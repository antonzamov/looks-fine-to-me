<?php

declare(strict_types=1);

require __DIR__ . '/shop.php';

// Stands for a proper login. How to do that one wrong is case 11.
session_start();
$_SESSION['customer_id'] = (int) $_GET['id'];
