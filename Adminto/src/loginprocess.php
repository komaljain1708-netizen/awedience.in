<?php
ob_start();
include_once('./includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['email']); 
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Escape inputs
        $usernameEsc = mysqli_real_escape_string($dbc, $username);
        $passwordEsc = mysqli_real_escape_string($dbc, $password);

        // ✅ Allow login using either email OR username
        $query = "
            SELECT * FROM admin_users 
            WHERE email='$usernameEsc' 
            AND pass='$passwordEsc'
            AND status = 1
            LIMIT 1
        ";

        $result = mysqli_query($dbc, $query);

        if (!$result) {
            die("Query Error: " . mysqli_error($dbc));
        }

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // ✅ Save session values
            $_SESSION['admin_id']       = $row["id"];
            $_SESSION['username'] = !empty($row["username"]) ? $row["username"] : $row["email"];
            $_SESSION['email']    = $row["email"];

            header("Location: indexdasboard.php");
            exit;
        } else {
            echo "<script>alert('❌ No match found! Check your email/username or password'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('⚠ Please enter Username/Email and Password!'); window.location.href='index.php';</script>";
    }
}
?>