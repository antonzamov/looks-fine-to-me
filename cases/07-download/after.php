<?php

require __DIR__ . '/../../lab/shop.php';

$folder = realpath(__DIR__ . '/manuals') . DIRECTORY_SEPARATOR;
$file = realpath($folder . $_GET['file']);

// Do not repair the name. Let the system work out where it leads and look at
// the result. The separator matters: without it "manuals-internal" would pass.
if ($file === false || !str_starts_with($file, $folder) || !is_file($file)) {
    refuse(404, 'File not found');
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
readfile($file);
