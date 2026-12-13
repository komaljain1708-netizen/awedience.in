<?php
session_start();
include_once('./includes/connect.php');
date_default_timezone_set('Asia/Kolkata');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);

    if (!empty($email)) {

        $emailEsc = mysqli_real_escape_string($dbc, $email);

        $query  = "SELECT id FROM signup WHERE email='$emailEsc' LIMIT 1";
        $result = mysqli_query($dbc, $query);

        if ($result && mysqli_num_rows($result) === 1) {

            $token   = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

          mysqli_query(
            $dbc,
            "UPDATE signup 
             SET reset_token='$token', reset_expires='$expires' 
             WHERE email='$emailEsc' 
             LIMIT 1"
        );
                
            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type:text/html; charset=UTF-8\r\n";
            $headers .= "From: Awedience <no-reply@awedience.in>\r\n";

            $resetLink = SITE_URL . 'reset-password.php?token=' . urlencode($token);

            // EMAIL TEMPLATE
            $subject = "Reset Your Awedience Password";

            $message = '
            <!DOCTYPE html>
            <html>
            <head>
              <meta charset="UTF-8">
            </head>
            <body style="font-family:Arial; background:#f5f5f5; padding:20px;">
              <table width="100%">
                <tr>
                  <td align="center">
                    <table width="600" style="background:#fff; padding:30px; border-radius:8px;">
                      <tr>
                        <td>
                          <img src="' . SITE_URL . 'src/images/welcome_banner.png"
                               alt="Welcome to Awedience"
                               width="600"
                               style="display:block; width:100%; max-width:600px;">
                          <br>
                          <img src="' . SITE_URL . 'src/images/forgot_password.png"
                               alt="Forgot Password"
                               width="600"
                               style="display:block; width:100%; max-width:600px;">
                          <br>
                        </td>
                      </tr>
            
                      <tr>
                        <td>
                          <p>Hey cinebuff,</p>
            
                          <p>
                            We get it. Between cliffhangers, plot twists, and too many logins, it happens.
                          </p>
            
                          <p>
                            No big deal &ndash; click below to reset your password and get back to curating your watchlist.
                          </p>
            
                          <p style="text-align:center; margin:30px 0;">
                            <a href="'.$resetLink.'"
                               style="background:#ff3d00; color:#fff; padding:12px 25px;
                                      text-decoration:none; border-radius:5px;">
                              Reset my password
                            </a>
                          </p>
            
                          <p>
                            And hey, while you&rsquo;re at it &ndash; maybe add that film you almost forgot existed 😉
                          </p>
            
                          <p style="margin-top:30px;">
                            &ndash; The Awedience Crew 🎥
                          </p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </body>
            </html>
            ';




            mail($emailEsc, $subject, $message, $headers);

            echo "<script>alert('Reset link sent to your email'); window.location='index.php';</script>";
            exit;

        } else {
            echo "<script>alert('No account found with this email');</script>";
        }
    } else {
        echo "<script>alert('Please enter your email');</script>";
    }
}
?>
<!--<script src="src/js/bootstrap.bundle.min.js"></script>-->

<!-- Forgot Password Modal -->
<!--<div class="modal fade" id="forgotPassword" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">-->
<!--  <div class="modal-dialog modal-dialog-centered">-->
<!--    <div class="modal-content card shadow p-4 radius_8">-->

<!--      <div class="modal-header border-0 p-0 mb-3">-->
<!--        <h3 class="modal-title" id="forgotPasswordLabel">Forgot Password</h3>-->
<!--        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
<!--      </div>-->

<!--      <div class="modal-body p-0">-->
<!--        <form method="POST">-->
<!--          <div class="mb-3">-->
<!--            <label class="form-label">Email *</label>-->
<!--            <input type="email"-->
<!--                   name="email"-->
<!--                   class="form-control"-->
<!--                   placeholder="Enter your registered email"-->
<!--                   required>-->
<!--          </div>-->

<!--          <button class="btn login_btn w-100" >-->
<!--            Send Reset Link-->
<!--          </button>-->

<!--          <div class="text-center mt-3">-->
<!--            <a href="#" data-bs-dismiss="modal" class="small">Back to Login</a>-->
<!--          </div>-->
<!--        </form>-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</div>-->

<!DOCTYPE html>
<!--<html lang="en">-->
<!--<head>-->
<!--  <meta charset="utf-8">-->
<!--  <title>Forgot Password</title>-->
<!--  <link href="src/css/bootstrap.min.css" rel="stylesheet">-->
<!--</head>-->
<!--<body class="bg-light">-->
<?php 
$pageRobots = 'noindex, nofollow';
include_once('./includes/header.php');
?>


<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh; color:#3a3939">
  <div class="card p-4 shadow" style="max-width:400px; width:100%;">
    <h3 class="mb-3" style="color: #3a3939;">Forgot Password</h3>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <button class="btn login_btn w-100">Send Reset Link</button>

      <div class="text-center mt-3">
        <a href="index.php">Back to Login</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
