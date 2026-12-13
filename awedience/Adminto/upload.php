<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<pre>";

echo "PHP FILE RUNNING<br><br>";

/* CURRENT PATH */

echo "DIR : " . __DIR__ . "<br><br>";

/* UPLOAD DIRECTORY */

$uploadDir = __DIR__ . '/src/uploads/blog/';

echo "UPLOAD DIR : " . $uploadDir . "<br><br>";

/* DIRECTORY CHECK */

if (!is_dir($uploadDir)) {

    echo "DIRECTORY NOT FOUND<br>";

    if (mkdir($uploadDir, 0755, true)) {

        echo "DIRECTORY CREATED<br>";

    } else {

        die("FAILED TO CREATE DIRECTORY");
    }
}

/* WRITE PERMISSION */

if (!is_writable($uploadDir)) {

    die("FOLDER NOT WRITABLE");
}

echo "FOLDER WRITABLE<br><br>";

/* FILE CHECK */

if (!isset($_FILES['file'])) {

    echo "NO FILE RECEIVED<br>";

    print_r($_FILES);

    exit;
}

echo "FILES RECEIVED<br><br>";

print_r($_FILES);

$file = $_FILES['file'];

echo "<br><br>";

/* PHP UPLOAD ERROR */

if ($file['error'] != 0) {

    die("UPLOAD ERROR CODE : " . $file['error']);
}

/* EXTENSION */

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

echo "EXTENSION : " . $ext . "<br><br>";

$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowed)) {

    die("INVALID FILE TYPE");
}

/* NEW FILE */

$newName = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $file['name']);

echo "NEW FILE : " . $newName . "<br><br>";

/* TARGET */

$targetPath = $uploadDir . $newName;

echo "TARGET : " . $targetPath . "<br><br>";

/* MOVE FILE */

if (move_uploaded_file($file['tmp_name'], $targetPath)) {

    echo "UPLOAD SUCCESS<br><br>";

    echo "IMAGE URL : ";

    echo 'src/uploads/blog/' . $newName;

} else {

    echo "UPLOAD FAILED<br><br>";

    print_r(error_get_last());
}

?>