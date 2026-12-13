<?php

header('Content-Type: application/json');

$dir = __DIR__ . '/src/uploads/blog/';

if (!is_dir($dir)) {

    mkdir($dir, 0755, true);
}

if (isset($_FILES['upload'])) {

    $name = time() . '_' . basename($_FILES['upload']['name']);

    move_uploaded_file($_FILES['upload']['tmp_name'], $dir . $name);

    $url = 'https://awedience.in/awedience/Adminto/src/uploads/blog/' . $name;

    echo json_encode([

        'uploaded' => true,

        'url' => $url

    ]);

    exit;
}

echo json_encode([
    'uploaded' => false
]);