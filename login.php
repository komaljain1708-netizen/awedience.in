<?php
ob_start();
include_once('./includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['email_username'] ?? ''); 
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        
        // Use prepared statement to safely query user
        $user = getRow(
            $dbc, 
            "SELECT id, username, email, password FROM signup WHERE (email = ? OR username = ?) AND delete_status = 0 LIMIT 1",
            [$username, $username],
            'ss'
        );
        if ($user && verifyPassword($password, $user['password'])) {
            // Password matches - Set session
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = !empty($user['username']) ? $user['username'] : $user['email'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['login'] = 'yes';

            // Generate remember token
            $token = bin2hex(random_bytes(32));
            
            setcookie(
                "remember_token",
                $token,
                time() + (86400 * 30), // 30 days
                "/"
            );

            // Update remember token in database using prepared statement
            executeQuery($dbc, "UPDATE signup SET remember_token = ? WHERE id = ?", [$token, $user['id']], 'si');
            
            echo "<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({event:'login'});</script>";

            header("Location: profilePage.php");
            exit;
        } else {
            echo "<script>alert('❌ No match found! Check your email/username or password'); window.location.href='index.php';</script>";
        }

    } else {
        echo "<script>alert('⚠ Please enter Username/Email and Password!'); window.location.href='index.php';</script>";
    }
}
?>
