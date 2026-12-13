<?php
include_once('includes/connect.php');

$message = "";
$message_class = "alert-danger";

if (isset($_GET['token']) && !empty($_GET['token'])) {

    $token = mysqli_real_escape_string($dbc, $_GET['token']);

    // Check token exists
    $query = "SELECT id, email, status 
              FROM signup 
              WHERE verify_token='$token' 
              LIMIT 1";

    $result = mysqli_query($dbc, $query);

    if ($result && mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Already verified
        if ($user['status'] == 1) {

            $message = "✅ Your email is already verified.";
            $message_class = "alert-success";

        } else {

            // Verify account
            $update = "UPDATE signup 
                       SET status = 1,
                           verify_token = NULL,
                           update_date = NOW()
                       WHERE id = '".$user['id']."'";

            if (mysqli_query($dbc, $update)) {

                $message = "🎉 Your email has been verified successfully!";
                $message_class = "alert-success";

            } else {

                $message = "❌ Something went wrong. Please try again.";
            }
        }

    } else {

        $message = "❌ Invalid or expired verification link.";
    }

} else {

    $message = "❌ Verification token missing.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:#f5f5f5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .verify-box{
            background:#fff;
            width:400px;
            padding:35px;
            border-radius:10px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            text-align:center;
        }

        .verify-box h2{
            margin-bottom:20px;
            color:#111;
        }

        .alert{
            padding:15px;
            border-radius:6px;
            font-size:15px;
            font-weight:500;
            margin-bottom:20px;
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
            border:1px solid #c3e6cb;
        }

        .alert-danger{
            background:#f8d7da;
            color:#721c24;
            border:1px solid #f5c6cb;
        }

        .btn{
            display:inline-block;
            padding:12px 20px;
            background:#000;
            color:#fff;
            text-decoration:none;
            border-radius:5px;
            transition:0.3s;
        }

        .btn:hover{
            background:#333;
        }
    </style>
</head>
<body>

<div class="verify-box">

    <h2>Awedience Email Verification</h2>

    <div class="alert <?php echo $message_class; ?>">
        <?php echo $message; ?>
    </div>

    <a href="index.php" class="btn">Go to Login</a>

</div>

</body>
</html>