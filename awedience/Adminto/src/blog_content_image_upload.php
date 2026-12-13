<?php

header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

$uploadDir = __DIR__ . '/src/uploads/blog/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!isset($_FILES['upload'])) {

    echo json_encode([
        'error' => [
            'message' => 'No file uploaded'
        ]
    ]);

    exit;
}

$file = $_FILES['upload'];

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

$allowed = ['jpg','jpeg','png','gif','webp'];

if (!in_array($ext, $allowed)) {

    echo json_encode([
        'error' => [
            'message' => 'Invalid file type'
        ]
    ]);

    exit;
}

$newName = time().'_'.$file['name'];

$target = $uploadDir . $newName;

if (move_uploaded_file($file['tmp_name'], $target)) {

    echo json_encode([
        'url' => SITE_URL . 'src/uploads/blog/' . $newName
    ]);

} else {

    echo json_encode([
        'error' => [
            'message' => 'Upload failed'
        ]
    ]);
}
?>