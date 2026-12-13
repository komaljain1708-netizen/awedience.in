<?php

$file = isset($_GET['file']) ? basename($_GET['file']) : '';

$path = __DIR__ . '/uploads/' . $file;

if (!file_exists($path)) {
    die('Image not found');
}

$mime = mime_content_type($path);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));

readfile($path);
exit;
?>