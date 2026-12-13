
<?php
http_response_code(404);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Awedience</title>
    <meta name="robots" content="noindex, follow">
 <link href="/src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/src/css/style.css" rel="stylesheet" />
  <link href="/src/css/searchOverlay.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="/src/css/owl.carousel.min.css" />
 <link rel="stylesheet" href="/src/css/blog.css" />
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #000;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
        }

        .error-code {
            font-size: clamp(100px, 22vw, 190px);
            line-height: 1;
            font-weight: 800;
            letter-spacing: 5px;
            color: #ffc247;
        }

        .error-title {
            font-size: clamp(28px, 5vw, 42px);
            font-weight: 700;
            margin: 22px 0 15px;
        }

        .error-description {
            max-width: 540px;
            margin: 0 auto 30px;
            color: #b9c8e2;
            font-size: 17px;
            line-height: 1.8;
        }

        .home-btn {
            display: inline-block;
            background: #ffc247;
            color: #101d32;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease;
        }

        .home-btn:hover {
            background: #ffda7b;
            color: #101d32;
            text-decoration: none;
        }

        .brand {
            position: absolute;
            top: 25px;
            left: 6%;
            color: #fff;
            font-size: 27px;
            font-weight: bold;
            text-decoration: none;
        }

        .brand span {
            color: #ffc247;
        }

        .footer-text {
            margin-top: 55px;
            color: #8fa6cc;
            font-size: 12px;
            letter-spacing: 3px;
        }
    </style>
</head>
<body>

<header class="py-2 my-2  border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <!-- Logo -->
        <a href="/" class="navbar-brand p-0 me-auto mt-1" id="dropdownNavLink" aria-expanded="false">
          <img src="/src/images/logo.svg" alt="Logo" />
        </a>
            <div class="d-flex align-items-center">
          <div class="flex-shrink-0 dropdown d-flex">
            <!--<a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
            <!--  aria-expanded="false">-->
</div>
</div>
 <!-- Login session end -->
      </div>
    </header><!-- Header Section end-->
<main class="error-page">
    <div>
        <div class="error-code">404</div>

        <h1 class="error-title">Oops! Page Not Found</h1>

        <p class="error-description">
            Looks like this page has gone off-screen!
            The page you are looking for may have been removed,
            renamed, or is temporarily unavailable.
        </p>

        <a href="/" class="home-btn">
            &#8962; &nbsp; Go Back Home
        </a>

        <div class="footer-text">
            GOOD MOVIES &nbsp; • &nbsp; BETTER VIBES
        </div>
    </div>
</main>

</body>
</html>
