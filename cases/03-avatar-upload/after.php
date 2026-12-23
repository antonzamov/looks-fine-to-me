<?php

require __DIR__ . '/../../lab/shop.php';

const EXTENSIONS = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG => 'png',
    IMAGETYPE_GIF => 'gif',
];

$picture = $_FILES['picture'];
if ($picture['size'] > 2 * 1024 * 1024) {
    refuse(422, 'The file is too large');
}

// $picture['type'] and $picture['name'] are whatever the sender has typed. The
// type comes from the content, and both name and extension come from us.
$type = getimagesize($picture['tmp_name'])[2] ?? null;
$extension = EXTENSIONS[$type] ?? refuse(422, 'Please choose a JPG, PNG or GIF file');

$name = bin2hex(random_bytes(16)) . ".$extension";
@mkdir(__DIR__ . '/uploads');
move_uploaded_file($picture['tmp_name'], __DIR__ . "/uploads/$name");

answer(['url' => "uploads/$name"]);
