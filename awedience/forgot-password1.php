<?php
session_start();
include_once('./includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');

    if (!empty($email)) {
        // Use prepared statement for safe email lookup
        $user = getRow($dbc, "SELECT id, email FROM signup WHERE email = ? LIMIT 1", [$email], 's');

        if ($user) {
            // Generate secure reset token
            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

            // Store token in database using prepared statement
            $success = executeQuery(
                $dbc,
                "UPDATE signup SET reset_token = ?, reset_expires = ? WHERE id = ?",
                [$token, $expires, $user['id']],
                'ssi'
            );

            if ($success) {
                // Build reset link
                $resetLink = SITE_URL . 'reset-password.php?token=' . $token;

                // Send email
                $subject = "🔐 Password Reset Request - Awedience";
                $headers = "From: no-reply@awedience.local\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                
                $message = "
                    <html>
                    <head><title>Password Reset</title></head>
                    <body style=\"font-family: Arial, sans-serif;\">
                        <h2>Password Reset Request</h2>
                        <p>Click the link below to reset your password (valid for 1 hour):</p>
                        <a href=\"$resetLink\" style=\"background: #000; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;\">
                            Reset Password
                        </a>
                        <p>If you didn't request this, please ignore this email.</p>
                    </body>
                    </html>
                ";

                mail($user['email'], $subject, $message, $headers);
                echo "<script>alert('✅ Reset link sent to your email (check spam folder too).'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('❌ An error occurred. Please try again.'); window.location.href='index.php';</script>";
            }
        } else {
            // Don't reveal if email exists (security best practice)
            echo "<script>alert('✅ If an account exists with that email, a reset link has been sent.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('⚠ Please enter your email address.'); window.location.href='index.php';</script>";
    }
}
?>
            exit;
        } else {
            echo "<script>alert('No account found with this email');</script>";
        }
    } else {
        echo "<script>alert('⚠ Please enter your email');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forgot Password</title>
  <link href="src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="src/css/style.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <main class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4 radius_8" style="max-width:400px; width:100%;">
      <div class="modal-header border-0 p-0 mb-3">
        <h3 class="modal-title mb-0">Forgot Password</h3>
      </div>

      <div class="modal-body p-0">
        <form method="POST">
          <div class="form-outline mb-4">
            <label class="form-label">Email*</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
          </div>
          <button class="btn login_btn w-100" type="submit">Send Reset Link</button>
          <div class="text-center mt-3">
            <a href="index.php" class="small">Back to Login</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</body>
</html>
