<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $country_code = $_POST['country_code'];
    $mobile       = $_POST['mobile'];
    $full_mobile = $country_code . $mobile;
    
    $_SESSION['signup']['username'] = $_POST['username'];
    $_SESSION['signup']['firstname'] = $_POST['firstname'];
    $_SESSION['signup']['lastname'] = $_POST['lastname'];
    $_SESSION['signup']['email'] = $_POST['email'];
    $_SESSION['signup']['mobile'] = $full_mobile;
    $_SESSION['signup']['password'] = $_POST['password'];
    $_SESSION['signup']['dob'] = $_POST['dob'];
    $_SESSION['signup']['tnc'] = $_POST['tnc'];
    $_SESSION['signup']['bio'] = $_POST['bio'];

    header("Location: watchingNow/movies.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to Awedience</title>

    <!-- Bootstrap core CSS -->
    <link href="../src/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../src/css/style.css" rel="stylesheet" />



    <style>
      /* small styles for inline errors & password checklist */
      .field-error { color: #d9534f; font-size: 0.85rem; margin-top: 4px; display: none; }
      .field-valid { color: #28a745; font-size: 0.85rem; margin-top: 4px; display: none; }
      .pw-checklist { font-size: 0.85rem; margin-top: 6px; }
      .pw-checklist li { list-style: none; margin: 3px 0; }
      .pw-ok { color: #28a745; display: inline-block; width:18px; }
      .pw-no { color: #d9534f; display: inline-block; width:18px; }
    </style>
    <style>
    .password-container {
      position: relative;
      /*width: 250px;*/
    }
    .password-container input {
      width: 100%;
      padding-right: 30px;
    }
    .eye-icon {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      user-select: none;
    }
    small {
      font-size: 14px;
      color: #444;
    }


  </style>
  
<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;
f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NTDX5N22');
</script>
<!-- End Google Tag Manager -->

  </head>
  <body>
<!-- Google Tag Manager (noscript) -->
<noscript>
  <iframe
    src="https://www.googletagmanager.com/ns.html?id=GTM-NTDX5N22"
    height="0"
    width="0"
    style="display:none;visibility:hidden">
  </iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->


    <main class="container">
      <header class="py-2 my-2  border-bottom radius_8 bg_white">
        <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
          <a
            href="../index.php"
            class="navbar-brand p-0 me-auto"
            id="dropdownNavLink"
            aria-expanded="false"
          >
            <img src="../src/images/logo.svg" alt="Logo"  />
          </a>

          <div class="d-flex align-items-center">
           
          </div>
        </div>
      </header>

      <div class="container-xxl position-relative w-93vh mt-5 pt-5">
        <div class="row">
          <div class="col-12 text-white d-flex py-3">
            <a href="javascript:history.back()" class="py-1"><img src="../src/images/back.png"/></a>
            <h4 class="m-0 mt-2 ml-2">&nbsp;&nbsp;Your awedience journey begins here</h4>
          </div>
          <section class="p-2 position-relative clearfix" id="personalInfo">
            <form method="post" enctype="multipart/form-data" id="signupForm">
              <div class="mb-3">
                <label for="firstName" class="form-label"
                  >First Name <span>*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="firstName"
                  name="firstname"
                  aria-describedby="First Name"
                  placeholder="Enter first name"
                  required = "required"
                />
                <div id="firstNameError" class="field-error">Only letters and spaces. Minimum 2 characters.</div>
              </div>
              <div class="mb-3">
                <label for="lastName" class="form-label"
                  >Last Name<span>*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="lastName"
                  name="lastname"
                  aria-describedby="last Name"
                  placeholder="Enter last name"
                  required = "required"
                />
                <div id="lastNameError" class="field-error">Only letters and spaces. Minimum 2 characters.</div>
              </div>
              <div class="mb-3">
                <label for="screenName" class="form-label"
                  >Screen Name<span>*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="screenName"
                  name="username"
                  aria-describedby="screen Name"
                  placeholder="Enter screen name"
                  required = "required"
                />
                <div id="screenNameError" class="field-error">Only letters, numbers and underscore. Minimum 3 characters.</div>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label"
                  >Email<span>*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="email"
                  name="email"
                  aria-describedby="email"
                  placeholder="Enter Your Email"
                  required = "required"
                />
                <div id="emailError" class="field-error">Enter a valid email address.</div>
              </div>
        

<div class="mb-3">
  <label class="form-label">Mobile Number<span>*</span></label>

  <div style="display:flex; gap:8px;">
    <select class="form-select" id="country_code" name="country_code" style="max-width:120px;">
      <option value="+91" data-length="10">🇮🇳 +91</option>
      <option value="+1" data-length="10">🇺🇸 +1</option>
      <option value="+44" data-length="10">🇬🇧 +44</option>
      <option value="+971" data-length="9">🇦🇪 +971</option>
      <option value="+61" data-length="9">🇦🇺 +61</option>
      <option value="+1" data-len="10">🇨🇦 +1</option>
      <option value="+81" data-len="10">🇯🇵 +81</option>
      <option value="+34" data-length="9">🇪🇸 Spain (+34)</option>

    </select>

    <input
      type="text"
      class="form-control"
      id="mobile"
      name="mobile"
      placeholder="Mobile number"
      maxlength="10"
      required
    >
  </div>

  <small id="mobileError" style="color:red; display:none;">
    Invalid mobile number
  </small>
</div>

     
                
              <!--  <p id="result"></p>-->
              <!--  <div id="mobileError" class="field-error">Only digits. Enter a 10-digit mobile number.</div>-->
  <!--            <div class="mb-3">-->
  <!--              <label for="password" class="form-label"-->
  <!--                >Password<span>*</span></label-->
  <!--              >-->
  <!--              <div class="password-container">-->
    
  <!--              <input-->
  <!--                type="text"-->
  <!--                class="form-control"-->
  <!--                id="password"-->
  <!--                name="password"-->
  <!--                aria-describedby="password"-->
  <!--                placeholder="Enter password"-->
  <!--                required = "required" onkeyup="updatePassword()"-->
  <!--              /><span class="eye-icon" id="eyeIcon"  onclick="togglePassword()">👁️</span>-->
  <!--</div>-->
  <!--              <div id="passwordError" class="field-error">Password must meet requirements below.</div>-->
        
                <!-- Password checklist -->
  <!--              <ul id="pwChecklist" class="pw-checklist">-->
  <!--                <li id="pwLen"><span class="pw-no">✗</span> Minimum 8 characters</li>-->
  <!--                <li id="pwUpper"><span class="pw-no">✗</span> Uppercase letter (A-Z)</li>-->
  <!--                <li id="pwLower"><span class="pw-no">✗</span> Lowercase letter (a-z)</li>-->
  <!--                <li id="pwNumber"><span class="pw-no">✗</span> Number (0-9)</li>-->
  <!--                <li id="pwSpecial"><span class="pw-no">✗</span> Special char (e.g. @ # $ % !)</li>-->
  <!--              </ul>-->
  <!--            </div>-->
  
  <div class="mb-3">
  <label for="password" class="form-label">Password<span>*</span></label>
  <div class="password-container">
    <input
      type="text"
      class="form-control"
      id="password"
      name="password"
      placeholder="Enter password"
      required
      onkeyup="validatePassword()"
    />
    <span class="eye-icon" id="eyeIcon" onclick="togglePassword()">👁️</span>
  </div>
  <div id="passwordError" class="field-error" style="color:red; display:none;">
    Password must be at least 8 characters, include uppercase, lowercase, number, and special character.
  </div>
</div>

             <div class="mb-3">
              <label for="mobile" class="form-label">DOB<span>*</span></label>
              <input type="date" class="form-control" id="dob" name="dob"
                placeholder="Enter Your dob"
                value="" />  <small id="dobError" style="color:red; display:none;">You must be at least 16 years old to create an account.</small>

            </div>
              <div class="mb-3">
                <label for="Bio" class="form-label">Bio <span>*</span></label>
                <textarea
                  class="form-control"
                  id="Bio"
                  rows="3"
                  name="bio"
                  placeholder="Describe your personality and your taste in entertainment in few words"
                  required = "required"
                ></textarea>
                <div id="bioError" class="field-error">Minimum 10 characters.</div>
                <!--<span class="mandatory_red">This is a mandatory field</span>-->
              </div>
               
            <div class="mb-3">
                <input type="checkbox" value="tnc" name="tnc">
                
<label class="form-label">
By continuing, you confirm that you are 16 years or older and agree to Awedience’s 
<a href="../terms.php" target="_blank">Terms of Use</a>. 
Read our 
<a href="../privacy.php" target="_blank">Privacy Policy</a>.
</label>
<br><br>
            </div>
            <div class="mb-3"></div>
          </section>
          <div class="d-grid btn_pos bottom-0 end-0 p-6">
             <input type="submit" class="btn btn-white w-100 next_btn" value="Next">
          </div>
          </form>
          
          <script>
window.dataLayer = window.dataLayer || [];
window.dataLayer.push({
    event: 'registration_view'
});
</script>
        </div>
      </div>
    </main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      // Helper to show/hide errors and toggle bootstrap validation classes
    //   function showError(inputEl, errorEl, msg) {
    //     if (errorEl) { errorEl.textContent = msg; errorEl.style.display = 'block'; }
    //     inputEl.classList.add('is-invalid');
    //     inputEl.classList.remove('is-valid');
    //   }
    const reportedRegistrationErrors = new Set();
    function showError(inputEl, errorEl, msg) {
        if (errorEl) {
            errorEl.textContent = msg;
            errorEl.style.display = 'block';
        }
          if (!reportedRegistrationErrors.has(inputEl.id)) {
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({
            event: 'registration_error',
            field_name: inputEl.name || inputEl.id,
            error_message: msg
          });
          reportedRegistrationErrors.add(inputEl.id);
        }
    
        inputEl.classList.add('is-invalid');
        inputEl.classList.remove('is-valid');
    
        // GTM: Track registration validation errors
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'registration_error'
        });
    }

      function showValid(inputEl, errorEl) {
        if (errorEl) { errorEl.style.display = 'none'; }
        reportedRegistrationErrors.delete(inputEl.id);
        inputEl.classList.remove('is-invalid');
        inputEl.classList.add('is-valid');
      }

      function hideValidation(inputEl, errorEl) {
        if (errorEl) { errorEl.style.display = 'none'; }
        reportedRegistrationErrors.delete(inputEl.id);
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
      
      // GTM: Track the first interaction with a registration field
let registrationStarted = false;

form.addEventListener('input', function (e) {
    if (
        !registrationStarted &&
        e.target.matches('input, select, textarea')
    ) {
        registrationStarted = true;

        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'registration_start'
        });
    }
});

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

     //  Mobile: allow only digits on keypress; maxlength 10. Validate length on input (handles paste)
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

        // const allOk = results.every(Boolean);
        // if (!allOk) {
        //   e.preventDefault();
        //   // focus first invalid field
        //   const firstInvalid = form.querySelector('.is-invalid');
        //   if (firstInvalid) firstInvalid.focus();
        //   else alert('Please fix the errors before submitting the form.');
        // }
        
        const allOk = results.every(Boolean);

if (!allOk) {
    e.preventDefault();

    // Focus the first invalid field
    const firstInvalid = form.querySelector('.is-invalid');

    if (firstInvalid) {
        firstInvalid.focus();
    } else {
        alert('Please fix the errors before submitting the form.');
    }
} else {
    // GTM: Validation passed; form is about to be submitted
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: 'registration_submit'
    });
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
  function validatePassword() {
  let password = document.getElementById("password").value;
  let errorBox = document.getElementById("passwordError");

  // Regex: min 8 chars, uppercase, lowercase, number, special char
  let regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%!]).{8,}$/;

  if (regex.test(password)) {
    errorBox.style.display = "none"; // Hide error if valid
  } else {
    errorBox.style.display = "block"; // Show error if invalid
  }
}

function togglePassword() {
  let pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}
  </script>
  <script>
document.addEventListener("DOMContentLoaded", function () {
  const dobInput = document.getElementById("dob");
  const today = new Date();
  const minDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate());

  // Set max date allowed (so user can't pick younger age)
  dobInput.max = minDate.toISOString().split("T")[0];
});
</script>


<script>
const countrySelect = document.getElementById("country_code");
const mobileInput = document.getElementById("mobile");
// const mobileError = document.getElementById("mobileError");

countrySelect.addEventListener("change", function () {
  const len = this.options[this.selectedIndex].dataset.length;
  mobileInput.value = "";
  mobileInput.maxLength = len;
});

mobileInput.addEventListener("input", function () {
  this.value = this.value.replace(/[^0-9]/g, "");

  const requiredLen =
    countrySelect.options[countrySelect.selectedIndex].dataset.length;

  if (this.value.length !== parseInt(requiredLen)) {
    mobileError.style.display = "block";
  } else {
    mobileError.style.display = "none";
  }
});
</script>



  </body>
</html>
