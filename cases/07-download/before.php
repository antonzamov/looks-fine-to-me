<?php

require __DIR__ . '/../../lab/shop.php';

// Remove ../ to prevent directory traversal
$file = __DIR__ . '/manuals/' . str_replace('../', '', $_GET['file']);

if (!is_file($file)) {
    refuse(404, 'File not found');
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
readfile($file);
