<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
ob_start();

// change_password.php
include_once('../includes/connect.php'); // DB connection file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['id'])) {
        $errors[] = "Session expired. Please login again.";
    } else {

        $userId   = $_SESSION['id'];
        $current  = $_POST['current_password'] ?? '';
        $new      = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        

        if (empty($current) || empty($new) || empty($confirm)) {
            $errors[] = "All fields are required.";
        } elseif ($new !== $confirm) {
            $errors[] = "New password and confirmation do not match.";
        } elseif (strlen($new) < 8) {
            $errors[] = "New password must be at least 8 characters.";
        }

        if (!$errors) {

            // Fetch current password hash
            $stmt = mysqli_prepare($dbc, "SELECT password, email, first_name FROM signup WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $userId);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);

if (!$user || !verifyPassword($current, $user['password'])) {
                $errors[] = "Current password is incorrect.";
            }
            elseif (verifyPassword($new, $user['password'])) {
                $errors[] = "New password must be different from the old password.";
            }
            else {
                $hashedPassword = hashPassword($new);
                $update = mysqli_prepare(
                    $dbc,
                    "UPDATE signup SET password = ?, update_date = NOW() WHERE id = ?"
                );
            
                mysqli_stmt_bind_param($update, 'si', $hashedPassword, $userId);
                mysqli_stmt_execute($update);
            
                if (mysqli_stmt_affected_rows($update)) {
                    $success = "Password updated successfully.";
                } else {
                    $errors[] = "Password update failed.";
                }
                mysqli_stmt_close($update);

                if (empty($errors)) {
                    $success = "Password changed successfully.";
                }

                // 🔔 SEND SECURITY EMAIL
                $email = $user['email'];
                $name  = $user['first_name'];

                $subject = "🔐 Your Awedience password was changed";
                $headers  = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8\r\n";
                $headers .= "From: Awedience <no-reply@awedience.in>\r\n";
                $secure_link = SITE_URL;
                $message = '
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset="UTF-8">
            <title>Password Changed</title>
            </head>
            <body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
            <td align="center">
            
            <table width="600" style="background:#ffffff;border-radius:8px;overflow:hidden;">
            <tr>
             <td>
            <img src="' . SITE_URL . 'src/images/welcome_banner.png"
                 alt="Welcome to Awedience"
                 width="600"
                 style="display:block; width:100%; max-width:600px;">
             <br>
            <img src="' . SITE_URL . 'src/images/password_change.png"
                 alt="Welcome to Awedience"
                 width="600"
                 style="display:block; width:100%; max-width:600px;">
                 <br>
            
            </td>
            </tr>
            
            <tr>
            <td style="padding:30px;">
            
            <h2>🔐 Your Awedience account just got a security upgrade!</h2>
            
            <p>Hey there, cinebuff 🎥</p>
            
            <p>
            Just letting you know — your <b>Awedience password has been changed successfully</b>.
            </p>
            
            <p>
            Smooth move! No plot twists here — just keeping your account safe and sound.
            </p>
            
            <p>
            If this was you, sit back, grab some popcorn 🍿 and continue binge-scrolling.
            </p>
            
            <p>
            If this wasn’t you (uh-oh), hit the button below faster than a jump-cut:
            </p>
            
            <p style="text-align:center;margin:30px 0;">
            <a href="'.$secure_link.'"
               style="background:#ece75f;color:#000;padding:14px 28px;
                      text-decoration:none;border-radius:6px;display:inline-block;">
            Secure my account
            </a>
            </p>
            
            <p>
            Stay safe, stay streaming.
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
                @mail($email, $subject, $message, $headers);
    
            }
        }
    }
}


// Simple CSRF protection: check or create token
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // You can extend by adding a hidden input csrf_token in the form and compare.
//     // For brevity, we assume session-based token is used elsewhere or you can add it.
    
//     $userId = $_SESSION['id'];

//     // Fetch POST safely
//     $current = $_POST['current_password'] ?? '';
//     $new = $_POST['new_password'] ?? '';
//     $confirm = $_POST['confirm_password'] ?? '';


//   // Validation
//     if (empty($current) || empty($new) || empty($confirm)) {
//         $errors[] = "All fields are required.";
//     } elseif ($new !== $confirm) {
//         $errors[] = "New password and confirmation do not match.";
//     } elseif (strlen($new) < 8) {
//         $errors[] = "New password must be at least 8 characters.";
//     }
    
//     if (!$errors) {
//             // Get user's current password hash
//             $stmt = $pdo->prepare("SELECT password FROM signup WHERE id = :id LIMIT 1");
//             $stmt->execute([':id' => $userId]);
//             $user = $stmt->fetch();

//         if (!$user || !password_verify($current, $user['password'])) {
//             $errors[] = "Current password is incorrect.";
//         } elseif (password_verify($new, $user['password'])) {
//             $errors[] = "New password must be different from the old one.";
//         } else {
        
       
//                 // $update = $pdo->prepare("UPDATE signup SET password = :ph, update_date = NOW() WHERE id = :id");
//                 // $update->execute([':ph' => $new, ':id' => $userId]);
                
//                 $newHash = password_hash($new, PASSWORD_DEFAULT);

// $update = $pdo->prepare(
//     "UPDATE signup SET password = :ph, update_date = NOW() WHERE id = :id"
// );
// $update->execute([
//     ':ph' => $newHash,
//     ':id' => $userId
// ]);
// $success = "Password changed successfully.";



//             }
//         }
// }   
// // If not POST, redirect to form:
// header('Location: index.php');
// exit;

?>

<!-- change_password.html -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../src/css/style.css" rel="stylesheet" />
  <title>Change Password</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; }
    label { display:block; margin-top:10px; }
    input { width:100%; padding:8px; }
    .error { color: #b00020; }
    .success { color: #007700; }
  </style>
</head>
<body>
    <main class="container">
    <header class="py-2 my-2 border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <a href="../index.php" class="navbar-brand p-0 me-auto">
          <img src="../src/images/logo.png" alt="Logo" height="24" />
        </a>
        <!--<div class="d-flex align-items-center">-->
        <!--  <div class="flex-shrink-0 dropdown">-->
        <!--    <a href="#" class="d-block link-dark text-decoration-none" data-bs-toggle="dropdown">-->
        <!--      <img src="../src/images/profile_pic.png" alt="profile" width="32" height="32" class="rounded-circle" />-->
        <!--    </a>-->
        <!--  </div>-->
        <!--</div>-->
        
        <?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
      <div class="d-flex align-items-center">
          <div class="flex-shrink-0 dropdown">
            <!--<a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
            <!--  aria-expanded="false">-->
              <!--<a href="../../profilePage.php"><img src="./src/profile_images/<?php echo $rowlogin['profile_image']; ?>" alt="mdo" width="32" height="32" class="rounded-circle" /></a>-->
              <a href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . '/profilePage.php'; ?>"><img src="../src/profile_images/<?php echo $rowlogin['profile_image']; ?>" alt="mdo" width="32" height="32" class="rounded-circle" /></a>

          </div>
        </div>
    <?php
}else{
    ?>
          <!-- Login and Sign Up Buttons -->
          <div class="d-flex align-items-center">
            <div class="d-flex">
              <a
                href="#"
                class="d-block link-dark text-decoration-none py-2 mr-2"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal"
                >Login</a
              >&nbsp;&nbsp;
              <button type="button" class="btn bg_black">Sign Up</button>
            </div>
          </div>
          <?php } ?>
      </div>
    </header>
  <h2 class="mt-5 text-white">Change Password</h2>
  <?php if ($errors): ?>
    <div class="error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <div id="personalInfo">
      <form  method="post" autocomplete="off">
        <!-- CSRF token will be handled by server in session -->
        <label for="current_password" class="form-label">Current password</label>
        <input id="current_password" class="form-control"  name="current_password" type="password" required />
    
        <label for="new_password" class="form-label">New password</label>
        <input id="new_password" class="form-control"  name="new_password" type="password" required />
    
        <label for="confirm_password" class="form-label">Confirm new password</label>
        <input id="confirm_password" class="form-control"  name="confirm_password" type="password" required />
    
        <input type="submit" value="Change password" class="btn btn-white w-100 " />
      </form>
  </div>
  
   <!-- Delete Account Section -->
    <div>
      <h4 class="text-danger pt-4 pb-2">Delete Account</h4>
      <p class="text-white py-2">Deleting your account is permanent and cannot be undone.</p>
     
        <button type="button" onclick="return confirmDelete();" class="btn btn-outline-danger">Delete Account</button>
    </div>
</main>
</body>
</html>

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete() {
  Swal.fire({
    title: "Are you sure?",
    text: "Your account will be permanently deleted.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = './delete_account.php';
    }
  });
}
</script>
