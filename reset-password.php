<?php
session_start();
include_once('./includes/connect.php');

    if (isset($_GET['token'])) {
       $token = mysqli_real_escape_string(
        $dbc,
        trim(urldecode($_GET['token']))
    );
    
    $result = mysqli_query(
        $dbc,
        "SELECT id,email FROM signup 
         WHERE reset_token='$token'
         AND reset_expires > NOW()
         LIMIT 1"
    );


   
    if (!$result || mysqli_num_rows($result) == 0) {
        die("Invalid or expired reset link.");
    }
    $user = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = mysqli_real_escape_string($dbc, $_POST['token']);
    $password = trim($_POST['password']);

    
   if (!empty($password)) {
       
       
    $res = mysqli_query(
        $dbc,
        "SELECT email FROM signup
         WHERE reset_token='$token'
         AND reset_expires > NOW()
         LIMIT 1"
    );

    if (mysqli_num_rows($res) === 0) {
        die("Invalid or expired reset link.");
    }

    $row   = mysqli_fetch_assoc($res);
    $email = $row['email'];

    $hashedPassword = hashPassword($password);

    $stmt = mysqli_prepare(
        $dbc,
        "UPDATE signup 
         SET password = ?,
             reset_token = NULL,
             reset_expires = NULL 
         WHERE reset_token = ?
         AND email = ?
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'sss', $hashedPassword, $token, $email);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        die("Password reset failed or link expired.");
    }
    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Password reset successful! Please login now.');
        window.location.href='index.php';
    </script>";
    exit;

} else {
    echo "<script>alert('⚠ Please enter a new password');</script>";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password</title>
  <link href="src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="src/css/style.css" rel="stylesheet" />
</head>
<body class="bg-light">
  <main class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4 radius_8" style="max-width:400px; width:100%;">
      <div class="modal-header border-0 p-0 mb-3">
        <h3 class="modal-title mb-0">Reset Password</h3>
      </div>

      <div class="modal-body p-0">
        <form method="POST">
          <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
          <div class="form-outline mb-4">
            <label class="form-label">New Password*</label>
            <input type="text" name="password" id="passwordField" class="form-control" placeholder="Enter new password" required>
              <small id="passwordError" class="text-danger"></small>

          </div>
          <button class="btn login_btn w-100" type="submit">Reset Password</button>
          <div class="text-center mt-3">
            <a href="index.php" class="small">Back to Login</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</body>
</html>

<script>
const passwordField = document.getElementById('passwordField');
const passwordError = document.getElementById('passwordError');

// Regex: Min 8 chars, 1 upper, 1 lower, 1 number, 1 special
const strongPasswordRegex =
  /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

passwordField.addEventListener('input', () => {
  const value = passwordField.value;
  if (!strongPasswordRegex.test(value)) {
    passwordError.textContent = 
      'Password must be ≥8 characters, include upper, lower, number & special character.';
  } else {
    passwordError.textContent = '';
  }
});
</script>
