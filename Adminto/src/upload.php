<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$uploadDir = __DIR__ . '/src/uploads/blog/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (isset($_FILES['file'])) {

    $file = $_FILES['file'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {

        http_response_code(400);

        echo json_encode([
            'error' => 'Invalid file type'
        ]);

        exit;
    }

    $newName = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $file['name']);

    $targetPath = $uploadDir . $newName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {

        echo json_encode([
            'location' => 'src/uploads/blog/' . $newName
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            'error' => 'Upload failed'
        ]);
    }

} else {

    http_response_code(400);

    echo json_encode([
        'error' => 'No file uploaded'
    ]);
}
?>