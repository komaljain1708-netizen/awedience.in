<?php
ob_start();
session_start();
include_once('../includes/connect.php'); 

if (!isset($_SESSION['id'])) {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['id'];

$getUser = mysqli_prepare($dbc, "SELECT email, first_name FROM signup WHERE id = ?");
mysqli_stmt_bind_param($getUser, 'i', $user_id);
mysqli_stmt_execute($getUser);
$result = mysqli_stmt_get_result($getUser);
$user = mysqli_fetch_assoc($result);

$email = $user['email'];
$name  = $user['first_name'];



mysqli_begin_transaction($dbc);

try {
    
    $sql = "UPDATE signup SET delete_status = 1 WHERE id = ?";
    $stmt = mysqli_prepare($dbc, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    
    // $stmt = mysqli_prepare($dbc, "DELETE FROM signup WHERE user_id = ?");
    // mysqli_stmt_bind_param($stmt, 'i', $user_id);
    // mysqli_stmt_execute($stmt);
    

    $stmt = mysqli_prepare($dbc, "DELETE FROM user_favorites WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($dbc, "DELETE FROM user_testimonial WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);

    mysqli_commit($dbc);

    setcookie("remember_token", "", time() - 3600, "/");

    $_SESSION = [];
    session_unset();
    session_destroy();
    
$subject = "💔 Say it isn’t so — Awedience";
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: Awedience <no-reply@awedience.in>\r\n";

$restore_link = SITE_URL;

$message = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Goodbye from Awedience</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
 <td>
<img src="' . SITE_URL . 'src/images/welcome_banner.png"
     alt="Welcome to Awedience"
     width="600"
     style="display:block; width:100%; max-width:600px;">
 <br>
<img src="' . SITE_URL . 'src/images/good_bye.png"
     alt="Welcome to Awedience"
     width="600"
     style="display:block; width:100%; max-width:600px;">
     <br>

</td>
</tr>

<tr>
<td style="padding:30px;">

<h2>💔 You’re leaving?</h2>
<p><b>That’s a plot twist we didn’t see coming.</b></p>

<p>Say it isn’t so.</p>

<p>
Your Awedience account — your watchlists, favourites,
your whole cinematic persona — will soon fade to black.
</p>

<p>
We’ll miss having you on our screens, but if you ever want
to make a comeback (and we really hope you do), we’ll be here.
</p>

<p style="text-align:center;margin:30px 0;">
<a href="'.$restore_link.'"
   style="background:#000;color:#fff;padding:14px 28px;
          text-decoration:none;border-radius:6px;display:inline-block;">
Keep my account
</a>
</p>

<p>
Until then, thank you for being part of Awedience.
</p>

<p>
See you in the end credits. 🎬
</p>

<p style="margin-bottom:0;">
– The Awedience Crew 🎥
</p>

</td>
</tr>

</table>

</td>
</tr>
</table>
</body>
</html>';


mail($email, $subject, $message, $headers);



    header('Location: ../index.php?msg=Account+deleted+successfully');
    exit();

} catch (Exception $e) {
    mysqli_rollback($dbc);
    error_log("Account delete failed: " . $e->getMessage());
    echo "Something went wrong. Please try again later.";
}
?>
