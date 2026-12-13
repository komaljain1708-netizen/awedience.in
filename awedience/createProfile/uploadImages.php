<?php
ob_start();
session_start();
include_once('../includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $allowed = ['jpg','jpeg','png','gif'];
    $profileName = basename($_FILES['profilePic']["name"]);
    $ext = strtolower(pathinfo($profileName, PATHINFO_EXTENSION));
    $coverName = basename($_FILES['coverPic']["name"]);
    $ext1 = strtolower(pathinfo($coverName, PATHINFO_EXTENSION));
    // if (!in_array($ext, $allowed)) {
    //     die("Invalid profile image type");
    // }
    // if (!in_array($ext1, $allowed)) {
    //     die("Invalid profile image type");
    // }
    $profiledir = '../src/profile_images/';
    $coverdir = '../src/cover_images/';
    if (!is_dir($profiledir)) {
        mkdir($profiledir, 0777, true);
    }
    if (!is_dir($coverdir)) {
        mkdir($coverdir, 0777, true);
    }
    $profile = $_FILES['profilePic']['profileimg'];
    $cover = $_FILES['coverPic']['coverimg'];
    
    $profilePath = $profiledir . $profileName;
    $coverPath = $coverdir . $coverName;

    // Upload Profile
    if (!move_uploaded_file($_FILES['profilePic']["tmp_name"], $profilePath)) {
        echo "Profile uploadion fail";
    } 
    // Upload Cover
    if (!move_uploaded_file($_FILES['coverPic']["tmp_name"], $coverPath)) {
        echo "Profile uploadion fail";
    } 
    $_SESSION['signup']['profileimg'] = $profileName;
    $_SESSION['signup']['coverimg'] = $coverName;
    header("Location: personalInformation.php");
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
  <style>
    #preview img {
      width: 100px;
      height: 126px;
      border-radius: 16px;
      object-fit: cover;
    }

    .no-border {
      border: none !important;
    }
  </style>
</head>

<body>
  <main class="container">
    <header class="py-2 my-2 border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <a href="../index.php" class="navbar-brand p-0 me-auto" id="dropdownNavLink" aria-expanded="false">
          <img src="../src/images/logo.svg" alt="Logo" height="24" />
        </a>

        <div class="d-flex align-items-center">
          <!--<div class="flex-shrink-0 dropdown">-->
          <!--  <a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
          <!--    aria-expanded="false">-->
          <!--    <img src="../src/images/profile_pic.png" alt="mdo" width="32" height="32" class="rounded-circle" />-->
          <!--  </a>-->
          <!--</div>-->
        </div>
      </div>
    </header>

    <div class="container-xxl position-relative w-93vh mt-5 pt-5">
      <div class="row">
        <div class="col-12 text-white d-flex py-3">
          <a href="javascript:history.back()" class="py-1"><img src="../src/images/back.png" /></a>
          <h4 class="m-0 mt-2">
            &nbsp;&nbsp;Add your profile & cover picture
          </h4>
        </div>
        <form method="post" enctype="multipart/form-data" id="uploadForm">
          <section class="p-2 position-relative clearfix">
            <label for="profilePic" class="form-label" id="profilePicLabel">
              <input class="form-control" type="file" id="profilePic" name="profilePic" accept="image/*"
                onchange="previewImage(event)" />

              <div>
                <div id="preview" class="w-100"></div>
                <!--<img src="../src/images/cover-pic.jpg" alt="" class="w-100" />-->
              </div>
            </label>

            <label for="coverPic" class="form-label" id="coverPicLabel">
              <input class="form-control" type="file" name="coverPic" id="coverPic" accept="image/*" />
              <div class="preview-coverPic">
                <!-- <img src="../src/images/profile-pic.jpg" height = "190px" class="w-100"> -->
              </div>
            </label>
          </section>

          <div class="d-grid btn_pos bottom-0 end-0 p-3 w-100">
            <input type="submit" class="btn btn-white w-100 next_btn" value="Next" />
          </div>
        </form>
      </div>
    </div>
  </main>
  <script>
    document
      .getElementById("profilePic")
      .addEventListener("change", function (event) {
        let preview = document.getElementById("preview");
        let file = event.target.files[0];
        let label = document.getElementById("profilePicLabel");

        if (file) {
          let reader = new FileReader();
          reader.onload = function (e) {
            preview.innerHTML =
              "<img src='" + e.target.result + "' alt='Preview'>"
            label.classList.add("no-border");
          };
          reader.readAsDataURL(file);
        } else {
          preview.innerHTML = "No image selected";
          label.classList.remove("no-border");
        }
      });

    // Show image preview for coverPic
    document
      .getElementById("coverPic")
      .addEventListener("change", function (event) {
        let file = event.target.files[0];
        let container = event.target.parentElement.querySelector(
          ".preview-coverPic"
        );
        let label = document.getElementById("coverPicLabel");
        if (file && container) {
          let reader = new FileReader();
          reader.onload = function (e) {
            container.innerHTML =
              "<img src='" +
              e.target.result +
              "' height='190px' class='w-100' />";
            label.classList.add("no-border");
          };
          reader.readAsDataURL(file);
        } else if (container) {
          container.innerHTML = "";
          label.classList.remove("no-border");
        }
      });

    function previewImage(event) {
      let reader = new FileReader();
      reader.onload = function () {
        let output = document.getElementById("profilePicLabel");
        output.src = reader.result;
        output.style.display = "block";
      };
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>
  <script>
document.getElementById("uploadForm").addEventListener("submit", function (e) {
  const profilePic = document.getElementById("profilePic").files.length;
  const coverPic = document.getElementById("coverPic").files.length;

  if (!profilePic || !coverPic) {
    e.preventDefault(); // stop form submission
    alert("Please select both Profile Pic and Cover Pic before submitting.");
  }
});
</script>
</body>

</html>