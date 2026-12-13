<?php
ob_start();
session_start();
include_once('../includes/connect.php'); // DB connection file
include_once('./api/detail.php');


// Example: hardcoded user ID for demo (replace with your login system user id)
    $user_id = (int) $_SESSION['id'];
// Default values
$signup = [
    'username'  => '',
    'first_name' => '',
    'last_name'  => '',
    'email'     => '',
    'mobile'    => '',
    'password'  => '',
    'bio'       => '',
    'dob'   => ''
];

// Fetch existing record if available
$sql = "SELECT * FROM signup WHERE id = ?";
$stmt = mysqli_prepare($dbc, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($row = mysqli_fetch_assoc($result)) {
    $signup = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = mysqli_real_escape_string($dbc, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($dbc, $_POST['last_name']);
    $username  = mysqli_real_escape_string($dbc, $_POST['username']);
    $email     = mysqli_real_escape_string($dbc, $_POST['email']);
    $mobile    = mysqli_real_escape_string($dbc, $_POST['mobile']);
    // $password  = mysqli_real_escape_string($dbc, $_POST['password']);
    $dob  = mysqli_real_escape_string($dbc, $_POST['dob']);
    $bio       = mysqli_real_escape_string($dbc, $_POST['bio']);

    // Check if record exists
    $check_sql = "SELECT id FROM signup WHERE id = ?";
    $check_stmt = mysqli_prepare($dbc, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $user_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {
        // Update
        $update_sql = "UPDATE signup 
                       SET first_name=?, last_name=?, username=?, email=?, mobile=?, dob=?, bio=? 
                       WHERE id=?";
        $update_stmt = mysqli_prepare($dbc, $update_sql);
       mysqli_stmt_bind_param($update_stmt, "sssssssi", 
            $first_name, $last_name, $username, $email, $mobile, $dob, $bio, $user_id);
        mysqli_stmt_execute($update_stmt);
    } else {
        // Insert
        $insert_sql = "INSERT INTO signup (firstname, lastname, username, email, mobile, dob, bio) 
                       VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = mysqli_prepare($dbc, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "ssssssss", 
            $first_name, $last_name, $username, $email, $mobile, $dob, $bio);
        mysqli_stmt_execute($insert_stmt);

        $user_id = mysqli_insert_id($dbc);
    }
    header("Location: ../profilePage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome to Awedience</title>

  <link href="../src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../src/css/style.css" rel="stylesheet" />

  <style>
    .field-error { color: #d9534f; font-size: 0.85rem; margin-top: 4px; display: none; }
    .field-valid { color: #28a745; font-size: 0.85rem; margin-top: 4px; display: none; }
    .pw-checklist { font-size: 0.85rem; margin-top: 6px; }
    .pw-checklist li { list-style: none; margin: 3px 0; }
    .pw-ok { color: #28a745; display: inline-block; width:18px; }
    .pw-no { color: #d9534f; display: inline-block; width:18px; }
    .password-container { position: relative; }
    .password-container input { width: 100%; padding-right: 30px; }
    .eye-icon { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); cursor: pointer; user-select: none; }
    small { font-size: 14px; color: #444; }
  </style>
</head>
<body>
  <main class="container">
    <header class="py-2 my-2 border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <a href="../index.php" class="navbar-brand p-0 me-auto">
          <img src="../src/images/logo.png" alt="Logo" />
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

    <div class="container-xxl position-relative w-93vh mt-5 pt-5">
      <div class="row">
        <div class="col-12 text-white d-flex py-3">
          <a href="javascript:history.back()" class="py-1"><img src="../src/images/back.png"/></a>
          <h4 class="m-0 mt-2 ml-2">&nbsp;&nbsp;Personal Information</h4>
        </div>

        <section class="p-2 position-relative clearfix" id="personalInfo">
          <form method="post" enctype="multipart/form-data" id="signupForm">
            
            <div class="mb-3">
              <label for="firstName" class="form-label">First Name <span>*</span></label>
              <input type="text" class="form-control" id="firstName" name="first_name"
                placeholder="Enter first name" required
                value="<?php echo htmlspecialchars($signup['first_name']); ?>" />
            </div>

            <div class="mb-3">
              <label for="lastName" class="form-label">Last Name<span>*</span></label>
              <input type="text" class="form-control" id="lastName" name="last_name"
                placeholder="Enter last name" required
                value="<?php echo htmlspecialchars($signup['last_name']); ?>" />
            </div>

            <div class="mb-3">
              <label for="screenName" class="form-label">Screen Name<span>*</span></label>
              <input type="text" class="form-control" id="screenName" name="username"
                placeholder="Enter screen name" required
                value="<?php echo htmlspecialchars($signup['username']); ?>" />
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email<span>*</span></label>
              <input type="text" class="form-control" id="email" name="email"
                placeholder="Enter Your Email" required readonly
                value="<?php echo htmlspecialchars($signup['email']); ?>" />
            </div>

            <div class="mb-3">
              <label for="mobile" class="form-label">Mobile<span>*</span></label>
              <input type="text" class="form-control" id="mobile" name="mobile"
                placeholder="Enter Your Mobile Number" required readonly
                value="<?php echo htmlspecialchars($signup['mobile']); ?>" />
            </div>
             <div class="mb-3">
              <label for="dob" class="form-label">DOB<span>*</span></label>
              <input type="date" class="form-control" id="dob" name="dob"
                placeholder="Enter Your dob"
                value="<?php echo htmlspecialchars($signup['dob']); ?>" />
            </div>

            <!--<div class="mb-3">-->
            <!--  <label for="password" class="form-label">Password<span>*</span></label>-->
            <!--  <div class="password-container">-->
            <!--    <input type="password" class="form-control" id="password" name="password"-->
            <!--      placeholder="Enter password" required-->
            <!--      value="<?php echo htmlspecialchars($signup['password']); ?>" />-->
            <!--    <span class="eye-icon" id="eyeIcon" onclick="togglePassword()">👁️</span>-->
            <!--  </div>-->
            <!--</div>-->

            <div class="mb-5 mb-5">
              <label for="Bio" class="form-label">Bio <span>*</span></label>
              <textarea class="form-control" id="Bio" rows="3" name="bio" required
                placeholder="Describe your personality and your taste in entertainment in few words"><?php echo htmlspecialchars($signup['bio']); ?></textarea>
            </div>
<div class="d-grid btn_pos bottom-0 end-0 p-3 w-100">
              <input type="submit" class="btn btn-white w-100 " value="Save">
         
            </div>
          </form>
        </section>
      </div>
    </div>
  </main>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      // Helper to show/hide errors and toggle bootstrap validation classes
      function showError(inputEl, errorEl, msg) {
        if (errorEl) { errorEl.textContent = msg; errorEl.style.display = 'block'; }
        inputEl.classList.add('is-invalid');
        inputEl.classList.remove('is-valid');
      }
      function showValid(inputEl, errorEl) {
        if (errorEl) { errorEl.style.display = 'none'; }
        inputEl.classList.remove('is-invalid');
        inputEl.classList.add('is-valid');
      }
      function hideValidation(inputEl, errorEl) {
        if (errorEl) { errorEl.style.display = 'none'; }
        inputEl.classList.remove('is-invalid','is-valid');
      }

      // Elements
      const firstName = document.getElementById('firstName');
      const lastName  = document.getElementById('lastName');
      const screenName = document.getElementById('screenName');
      const email = document.getElementById('email');
      const mobile = document.getElementById('mobile');
      const password = document.getElementById('password');
      const bio = document.getElementById('Bio');
      const form = document.getElementById('signupForm');

      const firstNameError = document.getElementById('firstNameError');
      const lastNameError = document.getElementById('lastNameError');
      const screenNameError = document.getElementById('screenNameError');
      const emailError = document.getElementById('emailError');
      const mobileError = document.getElementById('mobileError');
      const passwordError = document.getElementById('passwordError');
      const bioError = document.getElementById('bioError');

      // Password checklist nodes
      const pwLen = document.getElementById('pwLen');
      const pwUpper = document.getElementById('pwUpper');
      const pwLower = document.getElementById('pwLower');
      const pwNumber = document.getElementById('pwNumber');
      const pwSpecial = document.getElementById('pwSpecial');

      // -------------------------
      // Keypress restrictions + input validation
      // -------------------------

      // Allow only alphabets & spaces for first/last name
      function nameKeyPress(e) {
        const allowed = /[a-zA-Z ]/;
        if (!allowed.test(e.key) && e.key.length === 1) { // allow control keys
          e.preventDefault();
          // Show immediate char error
          showError(e.target, e.target.id === 'firstName' ? firstNameError : lastNameError, 'Only letters and spaces are allowed.');
        }
      }
      firstName.addEventListener('keypress', nameKeyPress);
      lastName.addEventListener('keypress', nameKeyPress);

      // Validate name length on input (handle paste too)
      function validateNameInput(el, errorEl) {
        const val = el.value.trim();
        if (val === '') { hideValidation(el, errorEl); return false; }
        if (!/^[a-zA-Z ]+$/.test(val)) {
          showError(el, errorEl, 'Only letters and spaces are allowed.');
          return false;
        }
        if (val.length < 3) {
          showError(el, errorEl, 'Minimum 3 characters required.');
          return false;
        }
        showValid(el, errorEl);
        return true;
      }
      firstName.addEventListener('input', () => validateNameInput(firstName, firstNameError));
      lastName.addEventListener('input', () => validateNameInput(lastName, lastNameError));


      // Screen name: allow letters, numbers, underscore on keypress
      screenName.addEventListener('keypress', function(e){
        const allowed = /[a-zA-Z0-9_]/;
        if (!allowed.test(e.key) && e.key.length === 1) {
          e.preventDefault();
          showError(screenName, screenNameError, 'Only letters, numbers and underscore allowed.');
        }
      });
      screenName.addEventListener('input', function(){
        const v = screenName.value.trim();
        if (v === '') { hideValidation(screenName, screenNameError); return false; }
        if (!/^[a-zA-Z0-9_]+$/.test(v)) {
          showError(screenName, screenNameError, 'Only letters, numbers and underscore allowed.');
          return false;
        }
        if (v.length < 3) {
          showError(screenName, screenNameError, 'Minimum 3 characters required.');
          return false;
        }
        showValid(screenName, screenNameError);
        return true;
      });


      // Email: live format check
      email.addEventListener('input', function(){
        const v = email.value.trim();
        if (v === '') { hideValidation(email, emailError); return false; }
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(v)) {
          showError(email, emailError, 'Enter a valid email address.');
          return false;
        }
        showValid(email, emailError);
        return true;
      });

      // Mobile: allow only digits on keypress; maxlength 10. Validate length on input (handles paste)
      mobile.addEventListener('keypress', function(e){
        if (e.key.length === 1 && !/[0-9]/.test(e.key)) {
          e.preventDefault();
          showError(mobile, mobileError, 'Only digits allowed.');
        }
      });
      mobile.setAttribute('maxlength','10');
      mobile.addEventListener('input', function(){
        const v = mobile.value.replace(/\D/g,''); // strip non-digits (if pasted)
        if (mobile.value !== v) mobile.value = v;
        if (v === '') { hideValidation(mobile, mobileError); return false; }
        if (v.length !== 10) {
          showError(mobile, mobileError, 'Mobile number must be 10 digits.');
          return false;
        }
        showValid(mobile, mobileError);
        return true;
      });

      // Password: prevent spaces in keypress; update checklist on input
      password.addEventListener('keypress', function(e){
        if (e.key === ' ') {
          e.preventDefault();
          showError(password, passwordError, 'Spaces are not allowed in password.');
        }
      });

      function updatePasswordChecklist() {
        const v = password.value;
        const checks = {
          len: v.length >= 8,
          upper: /[A-Z]/.test(v),
          lower: /[a-z]/.test(v),
          number: /\d/.test(v),
          special: /[!@#$%^&*(),.?":{}|<>_\-+=\\\/\[\];'`~]/.test(v)
        };

        // update checklist items (tick/cross)
        pwLen.querySelector('span').textContent = checks.len ? '✓' : '✗';
        pwLen.querySelector('span').className = checks.len ? 'pw-ok' : 'pw-no';

        pwUpper.querySelector('span').textContent = checks.upper ? '✓' : '✗';
        pwUpper.querySelector('span').className = checks.upper ? 'pw-ok' : 'pw-no';

        pwLower.querySelector('span').textContent = checks.lower ? '✓' : '✗';
        pwLower.querySelector('span').className = checks.lower ? 'pw-ok' : 'pw-no';

        pwNumber.querySelector('span').textContent = checks.number ? '✓' : '✗';
        pwNumber.querySelector('span').className = checks.number ? 'pw-ok' : 'pw-no';

        pwSpecial.querySelector('span').textContent = checks.special ? '✓' : '✗';
        pwSpecial.querySelector('span').className = checks.special ? 'pw-ok' : 'pw-no';

        // show/hide main password error text
        if (v === '') {
          hideValidation(password, passwordError);
          return false;
        }
        const allOk = checks.len && checks.upper && checks.lower && checks.number && checks.special;
        if (allOk) {
          showValid(password, passwordError);
          return true;
        } else {
          showError(password, passwordError, 'Password must satisfy all requirements below.');
          return false;
        }
      }
      password.addEventListener('input', updatePasswordChecklist);

      // Bio: minimum 10 characters
      bio.addEventListener('input', function(){
        const v = bio.value.trim();
        if (v === '') { hideValidation(bio, bioError); return false; }
        if (v.length < 10) {
          showError(bio, bioError, 'Minimum 10 characters required.');
          return false;
        }
        showValid(bio, bioError);
        return true;
      });


      // -------------------------
      // On submit: final validation
      // -------------------------
      form.addEventListener('submit', function(e){
        // run all validators and collect results
        const results = [];
        results.push(validateNameInput(firstName, firstNameError));
        results.push(validateNameInput(lastName, lastNameError));
        results.push((function(){ return screenName.dispatchEvent(new Event('input')) || (screenName.value.trim().length>=3 && /^[a-zA-Z0-9_]+$/.test(screenName.value.trim())); })());
        results.push((function(){ email.dispatchEvent(new Event('input')); return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()); })());
        results.push((function(){ mobile.dispatchEvent(new Event('input')); return mobile.value.length === 10; })());
        results.push(updatePasswordChecklist());
        results.push((function(){ bio.dispatchEvent(new Event('input')); return bio.value.trim().length >= 10; })());

        const allOk = results.every(Boolean);
        if (!allOk) {
          e.preventDefault();
          // focus first invalid field
          const firstInvalid = form.querySelector('.is-invalid');
          if (firstInvalid) firstInvalid.focus();
          else alert('Please fix the errors before submitting the form.');
        }
      });

      // ensure validateNameInput is available for submit validator
      function validateNameInput(el, errorEl) {
        const val = el.value.trim();
        if (val === '') { hideValidation(el, errorEl); return false; }
        if (!/^[a-zA-Z ]+$/.test(val)) {
          showError(el, errorEl, 'Only letters and spaces are allowed.');
          return false;
        }
        if (val.length < 3) {
          showError(el, errorEl, 'Minimum 3 characters required.');
          return false;
        }
        showValid(el, errorEl);
        return true;
      }

    </script>
    <script>
    function togglePassword() {
      var pwdInput = document.getElementById("password");
      var eye = document.getElementById("eyeIcon");

      // Toggle input type
      if (pwdInput.type === "password") {
        pwdInput.type = "text";
        eye.textContent = "🙈"; // change icon
      } else {
        pwdInput.type = "password";
        eye.textContent = "👁️"; // change icon
      }

      // Show password text below
      document.getElementById("showPwd").innerText = pwdInput.value;
    }

    function updatePassword() {
      var pwd = document.getElementById("password").value;
      document.getElementById("showPwd").innerText = pwd;
    }
    
    function checkMobile() {
    var mobile = document.getElementById("mobile").value;
    
    $.ajax({
      url: "check_mobile.php",
      type: "POST",
      data: { mobile: mobile },
      success: function(response){
        $("#result").html(response);
      }
    });
  }
  </script>
  </body>
</html>
