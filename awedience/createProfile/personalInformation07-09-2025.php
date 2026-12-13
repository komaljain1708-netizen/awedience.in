<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['signup']['username'] = $_POST['username'];
    $_SESSION['signup']['firstname'] = $_POST['firstname'];
    $_SESSION['signup']['lastname'] = $_POST['lastname'];
    $_SESSION['signup']['email'] = $_POST['email'];
    $_SESSION['signup']['mobile'] = $_POST['mobile'];
    $_SESSION['signup']['password'] = $_POST['password'];
    $_SESSION['signup']['bio'] = $_POST['bio'];

    header("Location: watchingNow/movies.php");
    exit();
}else{
    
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
  </head>
  <body>
    <main class="container">
      <header class="py-2 my-2  border-bottom radius_8 bg_white">
        <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
          <a
            href="../index.php"
            class="navbar-brand p-0 me-auto"
            id="dropdownNavLink"
            aria-expanded="false"
          >
            <img src="../src/images/logo.png" alt="Logo" height="24" />
          </a>

          <div class="d-flex align-items-center">
            <div class="flex-shrink-0 dropdown">
              <a
                href="#"
                class="d-block link-dark text-decoration-none  "
                id="dropdownUser2"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <img
                  src="../src/images/profile_pic.png"
                  alt="mdo"
                  width="32"
                  height="32"
                  class="rounded-circle"
                />
              </a>
              
            </div>
          </div>
        </div>
      </header>

      <div class="container-xxl position-relative w-93vh mt-5 pt-5">
        <div class="row">
          <div class="col-12 text-white d-flex py-3">
            <a href="javascript:history.back()" class="py-1"><img src="../src/images/back.png"/></a>
            <h4 class="m-0 mt-2 ml-2">&nbsp;&nbsp;Personal Information</h4>
          </div>
          <section class="p-2 position-relative clearfix" id="personalInfo">
            <form method="post" enctype="multipart/form-data">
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
              </div>
              <div class="mb-3">
                <label for="screenName" class="form-label"
                  >Email<span>*</span></label
                >
                <input
                  type="email"
                  class="form-control"
                  id="screenName"
                  name="email"
                  aria-describedby="email"
                  placeholder="Enter Your Email"
                  required = "required"
                />
              </div>
              <div class="mb-3">
                <label for="screenName" class="form-label"
                  >Mobile<span>*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="screenName"
                  name="mobile"
                  aria-describedby="mobile"
                  placeholder="Enter Your Mobile Number"
                  required = "required"
                />
              </div>
              <div class="mb-3">
                <label for="screenName" class="form-label"
                  >Password<span>*</span></label
                >
                <input
                  type="password"
                  class="form-control"
                  id="screenName"
                  name="password"
                  aria-describedby="password"
                  placeholder="Enter password"
                  required = "required"
                />
              </div>
              <div class="mb-3">
                <label for="Bio" class="form-label">Bio <span>*</span></label>
                <textarea
                  class="form-control mandatory_red_border"
                  id="Bio"
                  rows="3"
                  name="bio"
                  placeholder="Describe your personality and your taste in entertainment in few words"
                  required = "required"
                ></textarea>
                <span class="mandatory_red">This is a mandatory field</span>
              </div>
            
          </section>
          <div class="d-grid btn_pos bottom-0 end-0 p-3">
             <input type="submit" class="btn btn-white w-100 next_btn" value="Next">
            <!--<button class="btn btn-white" type="button" onclick="location.href='watchingNow/movies.html'">-->
            <!--  <div class="d-flex justify-content-between">-->
            <!--    <span class="text-left">Next</span>-->
            <!--    <span class="text-right"-->
            <!--      ><img src="../src/images/back_Icon.svg"-->
            <!--    /></span>-->
            <!--  </div>-->
            <!--</button>-->
          </div>
          </form>
        </div>
      </div>
    </main>
  </body>
</html>
