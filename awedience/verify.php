<?php
include_once('includes/connect.php');

$message = "";

if (isset($_GET['token']) && !empty($_GET['token'])) {

    $token = mysqli_real_escape_string($dbc, $_GET['token']);

    // Check token exists & not verified
    $query = "SELECT id, email, status FROM signup 
              WHERE verify_token='$token' LIMIT 1";
    $result = mysqli_query($dbc, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if ($user['status'] == 0) {
            $message = "✅ Your email is already verified.";
        } else {

            // Verify user
            $update = "UPDATE signup 
                       SET status=1, verify_token=NULL, update_date=NOW() 
                       WHERE id='".$user['id']."'";

            if (mysqli_query($dbc, $update)) {
               $message = "🎉 Your email has been verified successfully!";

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
