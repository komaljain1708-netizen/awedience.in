<?php
require_once '../includes/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Mood Based Movie Suggestions | Awedience</title>

  <link rel="stylesheet" href="../src/css/bootstrap.min.css">
  <link rel="stylesheet" href="../src/css/style.css">
   <link rel="stylesheet" href="../src/css/blog.css">
  <link rel="stylesheet" href="mood-suggestions.css">
</head>
<style>
    
.provider-thumb {
    height: 35px;
    width: 35px;
    border-radius: 18px;
    margin-left: 15px;
    background: #fff;
}
</style>
<body class="mood-suggestions-page">

  <main class="suggestion-shell landing-shell">

    <!-- Header -->
    <header class="suggestion-header">
      <a href="../index.php" class="back-link">
        <span aria-hidden="true">&#8592;</span> Back
      </a>
    </header>

    <!-- Smart Discovery -->
    <div class="smart-label">
      <span aria-hidden="true">&#10022;</span>
      SMART DISCOVERY
    </div>

    <!-- Banner -->
    <div class="discovery-art">
      <img
        src="../src/images/bannerSurpriseMe2.jpg"
        alt="A person relaxing while choosing something to watch"
      >
    </div>

    <!-- Main Heading -->
    <h2 class="landing-title">
      I&rsquo;m feeling like...
    </h2>

    <!-- Selection Options -->
    <div class="landing-actions">

      <!-- Mood -->
      <a href="mood.php" class="choice-card">
        <small>ATMOSPHERE CHECK</small>
        <strong>Mood</strong>
        <span aria-hidden="true">&#8250;</span>
      </a>

      <!-- Genre -->
      <a href="genre.php" class="choice-card">
        <small>PREFERENCE</small>
        <strong>Genre</strong>
        <span aria-hidden="true">&#8250;</span>
      </a>

    </div>

    <!-- Random -->
    <a href="suggestions.php?random=1" class="random-card">
      <span>
        <strong>Random</strong>
        <small>
          Randomly select something<br>
          you&rsquo;ll love
        </small>
      </span>

      <b aria-hidden="true">&#8250;</b>
    </a>
        <section class="py-3">
  <div class="row">
    <div class="col-12">
      <div class="where-watch-card">
        <!-- Collapsed Header -->
        <button id="whereToWatchToggler" class="where-watch-header btn p-0 w-100 text-start" data-toggle="collapse" data-target="#whereToWatch" aria-expanded="false" aria-controls="whereToWatch">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <h6 class="mb-0">Where to Watch</h6>
            </div>
          </div>
        </button>

        <!-- Expanded Provider List -->
        <div id="whereToWatch" class="collapse">
          <ul class="provider-list list-unstyled mb-0">
                            <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="./src/images/netflix.jpeg" alt="Netflix" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">Netflix</span>
                  </div>
                  <a class="external-icon" href="https://www.netflix.com/" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/3wF8xISfVlcrc8X3jaa3uMUFGAr.png" alt="fuboTV" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">fuboTV</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/gk7O3l9qHttE9F3hgDNnhbhlOs7.png" alt="MGM+ Amazon Channel" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">MGM+ Amazon Channel</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/mfbhzQwmQKjm7bLZPF5CTeu3Ilc.png" alt="Philo" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">Philo</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/surh9i8VYeeq9186fKHnUg5Q5dg.png" alt="MGM Plus Roku Premium Channel" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">MGM Plus Roku Premium Channel</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/q63Uzpu7JAs566vA2G23Lk7LcID.png" alt="MGM Plus" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">MGM Plus</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/6qPtM96UZkt3Bu4ZFPsDeHFWUZ2.png" alt="Spectrum On Demand" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">Spectrum On Demand</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="https://image.tmdb.org/t/p/original/eGUwOOIxcazwEBxqJpSN5sWEu6V.png" alt="Netflix Standard with Ads" class="provider-thumb" draggable="false">
                    <span class="provider-name ms-3">Netflix Standard with Ads</span>
                  </div>
                  <a class="external-icon" href="https://www.themoviedb.org/tv/124364-from/watch?locale=US" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </a>
                </li>
                          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
    <!-- Bottom Navigation -->
    <nav class="bottom-nav" aria-label="Primary navigation">

      <a class="active" href="../index.php">
        <span>⌂</span>
        Home
      </a>

      <a href="#">
        <span>▤</span>
        Subtext
      </a>

      <a href="#">
        <span>⌕</span>
        Search
      </a>

      <a href="#">
        <span>◉</span>
        Angela
      </a>

    </nav>

  </main>
  <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script>
    $(function () {
  var $collapse = $('#whereToWatch');
  var $toggler = $('#whereToWatchToggler .chev');
  $collapse.on('show.bs.collapse', function () {
    $toggler.addClass('open');
  });
  $collapse.on('hide.bs.collapse', function () {
    $toggler.removeClass('open');
  });
});

        
    
</script>
</body>
</html>