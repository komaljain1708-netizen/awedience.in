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
      <!-- header -->
      <header class="py-2 my-2 border-bottom radius_8 bg_white">
        <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
          <a
            href="../index.php"
            class="navbar-brand p-0 me-auto" 
            aria-expanded="false"
          >
            <img src="../src/images/logo.svg" alt="Logo" height="24" />
          </a>

          <div class="d-flex align-items-center">
            <!--<div class="flex-shrink-0 dropdown">-->
            <!--  <a-->
            <!--    href="#"-->
            <!--    class="d-block link-dark text-decoration-none  "-->
            <!--    id="dropdownUser2"-->
            <!--    data-bs-toggle="dropdown"-->
            <!--    aria-expanded="false"-->
            <!--  >-->
            <!--    <img-->
            <!--      src="../src/images/profile_pic.png"-->
            <!--      alt="mdo"-->
            <!--      width="32"-->
            <!--      height="32"-->
            <!--      class="rounded-circle"-->
            <!--    />-->
            <!--  </a>-->
              
            <!--</div>-->
          </div>
        </div>
      </header>
      <!-- header -->
      <div class="container-xxl position-relative w-93vh mt-2 pt-5">
        <div class="row">
          <div class="col-12 text-white d-flex  py-3">
            <a href="javascript:history.back()" class="py-2"><img src="../src/images/back.png"/></a>
            <h4 class="m-0 mt-2 ml-2">&nbsp;&nbsp;Add your profile & cover picture</h4>
          </div>
          <section class="p-2 position-relative clearfix">
            <div class="curved-edge-image">
              <img src="https://image.tmdb.org/t/p/original/blSthAPRbEOJBowdxppeQqNPRh9.jpg" alt="" class="w-100" />
              <button class="edit-btn position-absolute">
                  <img src="../src/images/MdEdit.png" alt="Edit" />
                </button>
            </div>
            <div id="profilePic">
               <img src="../src/images/cover-pic.jpg" height = "190px" class="w-100 border">
              <button class="edit-btn position-absolute">
                  <img src="../src/images/MdEdit.png" alt="Edit" />
                </button>
            </div>
          </section>
          <div class="d-grid btn_pos bottom-0 end-0 p-3">
           <input type="submit" class="btn btn-white w-100 next_btn" value="Next">
          </div>
        </div>
      </div>
    </main>
  </body>
</html>
