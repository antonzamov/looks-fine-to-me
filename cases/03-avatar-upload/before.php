<?php

require __DIR__ . '/../../lab/shop.php';

$picture = $_FILES['picture'];

// Allow only images
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($picture['type'], $allowedTypes, true)) {
    refuse(422, 'Please choose a JPG, PNG or GIF file');
}
if ($picture['size'] > 2 * 1024 * 1024) {
    refuse(422, 'The file is too large');
}

// basename() prevents directory traversal
$name = uniqid() . '-' . basename($picture['name']);
@mkdir(__DIR__ . '/uploads');
move_uploaded_file($picture['tmp_name'], __DIR__ . "/uploads/$name");

answer(['url' => "uploads/$name"]);
