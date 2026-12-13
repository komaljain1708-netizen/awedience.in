<?php
ob_start();
session_start();
include_once('../../includes/connect.php');
include_once('../../api/movie_api.php');
include_once('../../api/series_api.php');
$user_id = $_SESSION['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['signup']['movie']); 
    unset($_SESSION['signup']['series']); 
    if(isset($_SESSION['id']) && !empty($_SESSION['id'])){

     //   echo "ok";exit;
        // Movies

        if (!empty($_POST['movieselect'])) {
            foreach ($_POST['movieselect'] as $movieselect) {
                $_SESSION['signup']['movie'][] = $movieselect;
                $movieselect = (int)$movieselect;

                // Add to user_favorites if not already there
                $check = mysqli_query($dbc, "SELECT id FROM user_favorites WHERE user_id='$user_id' AND tmdb_id='$movieselect' AND type='movie'");
                if (mysqli_num_rows($check) == 0) {
                    mysqli_query($dbc, "INSERT INTO user_favorites (user_id,type_id,tmdb_id, type) VALUES ('$user_id', '$movieselect','$movieselect', 'movie')");
                }
                     //print_r($check);exit;
                
            }
        }
        

        // Series
        if (!empty($_POST['seriesselect'])) {
            foreach ($_POST['seriesselect'] as $seriesselect) {
                $_SESSION['signup']['series'][] = $seriesselect;
                $seriesselect = (int)$seriesselect;

                // Add to user_favorites if not already there
                $check = mysqli_query($dbc, "SELECT id FROM user_favorites WHERE user_id='$user_id' AND tmdb_id='$seriesselect' AND type='series'");
                if (mysqli_num_rows($check) == 0) {
                    mysqli_query($dbc, "INSERT INTO user_favorites (user_id,type_id, tmdb_id, type) VALUES ('$user_id', '$seriesselect','$seriesselect','series')");
                }
            }
        }

       header("Location: ../../profilePage.php");
        exit;
    } else {
        header("Location: ../../index.php");
        exit;
    }
}
$movielist = "SELECT tmdb_id FROM user_favorites where type='movie' and user_id='$user_id' ORDER BY id DESC";
$exe1 = mysqli_query($dbc, $movielist);

$favoriteIds = [];
while ($row = mysqli_fetch_assoc($exe1)) {
    $favoriteIds[] = $row['tmdb_id'];
}
// print_r($favoriteIds);
// $serieslist = "SELECT * FROM series_list ORDER BY id DESC";
// $exe2 = mysqli_query($dbc, $serieslist);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome to Awedience</title>

  <link href="../../src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../../src/css/style.css" rel="stylesheet" />
  <link href="../../src/css/searchOverlay.css" rel="stylesheet" />
</head>

<body>
<main class="container">
  <!-- Header -->
  <header class="py-2 my-2 border-bottom radius_8 bg_white">
    <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
      <a href="../../index.php" class="navbar-brand p-0 me-auto">
        <img src="../../src/images/logo.png" alt="Logo" height="24" />
      </a>

<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
      <div class="d-flex align-items-center">
          <div class="flex-shrink-0 dropdown">
            <!--<a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
            <!--  aria-expanded="false">-->
              <a href="../../profilePage.php"><img src="../../src/profile_images/<?php echo $rowlogin['profile_image']; ?>" alt="mdo" width="32" height="32" class="rounded-circle" /></a>
          </div>
        </div>
    <?php
}else{
    ?>
     <!-- Login and Sign Up Buttons -->
        <div class="d-flex align-items-center">
          <div class="d-flex">
            <a class="d-block link-dark text-decoration-none py-2 mr-2 logo" data-bs-toggle="modal" 
              data-bs-target="#exampleModal">Login</a>&nbsp;&nbsp;
            <button type="button" class="btn bg_black" onclick="location.href='home.php'">Sign Up</button>
          </div>
        </div>
    <?php
}
?>
    </div>
  </header>

  <!-- Content -->
  <div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchingNow">
    <div class="row">
      <div class="col-12 text-white d-flex pb-3">
        <a href="javascript:history.back()" class="p-2">
          <img src="../../src/images/back.png" />
        </a>
        <h4 class="m-0 mt-2">&nbsp;&nbsp;Watching Now</h4>
      </div>

      <form method="post" enctype="multipart/form-data">
        <!-- Search input -->
        <div class="input-group px-0">
            
            
          <div class="input-group px-0">
                    <input class="border-end-0 border rounded-pill" type="text" placeholder="Search for artists"
                        id="example-search-input" onfocus="this.placeholder='';" onblur="this.placeholder='search';"
                        oninput="filterMovies(this.value)" />
                </div>

          <span class="input-group-append">
            <button class="btn" type="button">
              <img src="../../src/images/search.png" alt="" />
            </button>
          </span>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-pills col-5" id="pills-tab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-home-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-home"
                    type="button" role="tab">Movies</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-profile"
                    type="button" role="tab">Series</button>
          </li>
        </ul>
        <div class="tab-content" id="pills-tabContent">
          <!-- Movies tab -->
          <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
            <div class="row">
              <?php 
              foreach ($allMovies as $row1) {
                $movieimg = $row1['poster_path'];
                $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                $id = $row1['id'];
              ?>
              <div class="col-4 position-relative p-2 position-middle">
                <input type="checkbox" value ="<?php echo $id;?>"
                       name="movieselect[]" <?php echo in_array($id, $favoriteIds) ? 'checked' : '' ?>
                       class="movie-checkbox" />
                <input type="hidden" name="moviename[<?php echo $id; ?>]"
                       value="<?php echo htmlspecialchars($row1['title'], ENT_QUOTES);?>" />
                <img src="<?php echo $path;?>"
                     class="movie-series-img"
                     alt="<?php echo htmlspecialchars($row1['title'], ENT_QUOTES);?>" />
                <span class="movie-selected_overlay" <?php echo in_array($id, $favoriteIds) ? '' : ' style="display: none"' ?>>
                  <img src="../../src/images/white_tick.svg"
                       alt="check"
                       class="movie-selected" <?php echo in_array($id, $favoriteIds) ? '' : ' style="display: none"' ?>
                       />
                </span>
              </div>
              <?php } ?>
            </div>
          </div>

          <!-- Series tab -->
          <div class="tab-pane fade" id="pills-profile" role="tabpanel">
            <div class="row">
                 <?php 
              foreach ($allSeries as $row1) { 
                $movieimg = $row1['poster_path'];
                $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                $id = $row1['id'];
                              ?>
              <div class="col-4 position-relative p-2 position-middle">
                <input type="checkbox" value ="<?php echo $id;?>"
                       name="seriesselect[]"
                       class="movie-checkbox" />
                <input type="hidden" name="seriesname[<?php echo $id; ?>]"
                       value="<?php echo htmlspecialchars($row1['name'], ENT_QUOTES);?>" />
                <img src="<?php echo $path;?>"
                     class="movie-series-img"
                     alt="<?php echo htmlspecialchars($row1['name'], ENT_QUOTES);?>" />
                <span class="movie-selected_overlay" style="display: none">
                  <img src="../../src/images/white_tick.svg"
                       alt="check"
                       class="movie-selected"
                       style="display: none" />
                </span>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>

        <!-- Next button -->
        <div class="d-grid btn_pos bottom-0 w-100 end-0 p-3">
          <input type="submit" onclick="return validateForm()" class="btn btn-white w-100 " value="Done">
        </div>
      </form>
    </div>
  </div>
</main>

<script src="../../src/js/bootstrap.min.js"></script>
<script>
// Checkbox highlight
document.querySelectorAll(".movie-checkbox").forEach(function (checkbox) {
  checkbox.addEventListener("change", function () {
    const parent = this.closest(".col-4");
    const img = parent.querySelector(".movie-series-img");
    const movie_overlay = parent.querySelector(".movie-selected_overlay");
    const tick = parent.querySelector(".movie-selected");
    if (this.checked) {
      img.style.border = "2px solid #fff";
      tick.style.display = "";
      movie_overlay.style.display = "";
    } else {
      img.style.border = "2px solid transparent";
      tick.style.display = "none";
      movie_overlay.style.display = "none";
    }
  });
});

// Search Overlay
function openSearchOverlay() {
  document.getElementById("searchOverlay").style.display = "block";
  setTimeout(function () {
    document.getElementById("overlay-search-input").focus();
  }, 100);
}
function closeSearchOverlay() {
  document.getElementById("searchOverlay").style.display = "none";
  document.getElementById("searchResults").innerHTML = "";
}

// Detect active tab -> search type
function getActiveType() {
  if (document.querySelector("#pills-home-tab").classList.contains("active")) {
    return "movie";
  }
  if (document.querySelector("#pills-profile-tab").classList.contains("active")) {
    return "series";
  }
  return "movie";
}

// Live search
async function handleSearchInput(keyword) {
  var keyword2 = keyword.trim();
  const container = document.getElementById("searchResults");
  container.innerHTML = "";

  if (keyword.length < 3) {
    container.innerHTML = "<p class='text-muted'>Type at least 3 characters...</p>";
    return;
  }

  const type2 = getActiveType();

  try {
    // const res = await fetch('../api/search.php?search=${encodeURIComponent(keyword)}&type=${type}');
    const res = await fetch('../../api/search.php?search='+ keyword2 +'&type=' + type2);
    const data = await res.json();

    if (data.error) {
      container.innerHTML = '<p class="text-danger">${data.error}</p>';
      return;
    }

    if (!data.length) {
      container.innerHTML = "<p class='text-muted'>No results found</p>";
      return;
    }

    data.forEach(item => {
      const poster = item.poster ? item.poster : "../../src/images/no_image.png";
      var title = item.title;
      var movietype = item.title;
      var movieid = item.id;
     container.innerHTML += '<div class="col-12 d-flex align-items-center mb-3">' +
        '<input type="checkbox" value ="'+movieid+'" name="selected"' +
                 ' class="movie-checkbox" onchange="matchCheckbox(this)"/>'+
          '<img src="'+ poster +'" class="movie-thumbnail me-3" width="50"/>' +
          '<div>' +
            '<h5 class="text-white mb-1">'+ title +'</h5>' +
            '<p class="text-muted mb-0">Type:'+ movietype +'</p>' +
          '</div></div>';
    });
  } catch (err) {
    container.innerHTML = '<p class="text-danger">Error: ${err.message}</p>';
  }
}
function openSearchOverlay() {
        document.getElementById("searchOverlay").style.display = "block";
        setTimeout(function () {
          document.getElementById("overlay-search-input").focus();
        }, 100);
      }
      function closeSearchOverlay() {
        // let selected = document.getElementsByName("selected");
        // let selected = [];

        //   for (let i = 0; i < selected.length; i++) {
        //     if (selected[i].checked) {
        //       selected.push(selected[i].value);
        //     }
        //   }
        document.getElementById("searchOverlay").style.display = "none";
        document.getElementById("overlay-search-input").value = '';
        handleSearchInput(""); // Reset filter if needed
      }
    function matchCheckbox(clickedBox) {
      let value = clickedBox.value;   // value of selected checkbox
      let isChecked = clickedBox.checked; // true/false

      // Get all checkboxes from both groups
      let allCheckboxes = document.querySelectorAll('input[type="checkbox"]');

      allCheckboxes.forEach(function(box) {
        if (box.value === value) {
          box.checked = isChecked; // set checked status same as clicked one
        }
      });
    }
     function filterMovies(keyword) {
            keyword = keyword.toLowerCase();
            document
                .querySelectorAll("#pills-tabContent .col-4")
                .forEach(function (col) {
                    const img = col.querySelector("img");
                    const p = col.querySelector("p");
                    const alt = img && img.alt ? img.alt.toLowerCase() : "";
                    const src = img && img.src ? img.src.toLowerCase() : "";
                    const pname = p && p.textContent ? p.textContent.toLowerCase() : "";
                    if (
                        alt.includes(keyword) ||
                        src.includes(keyword) ||
                        pname.includes(keyword)
                    ) {
                        col.style.display = "";
                    } else {
                        col.style.display = "none";
                    }
                });
        }
        
      
function getActiveTab() {
  return document.querySelector('#pills-tab .nav-link.active');
}

function goNext() {
  let activeTab = getActiveTab();
  console.log(activeTab);
  let nextTab = activeTab.parentElement.nextElementSibling;

  if (nextTab) {
    let nextLink = nextTab.querySelector('.nav-link');
     console.log(nextLink);
    let tab = new bootstrap.Tab(nextLink);
    console.log(tab);
    tab.show();
    return 1;
  }else{
      return 0;
  }
  //return;
}


async function handleSearchInput(keyword) {
  const container = document.getElementById("searchResults");
  container.innerHTML = "";

  if (keyword.length < 3) {
    return;
  }

  const type2 = getActiveType();

  try {
    const res = await fetch(`../../api/search.php?search=${encodeURIComponent(keyword)}&type=${type2}`);
    const data = await res.json();

    if (!data.length) {
      container.innerHTML = "<p class='text-muted'>No results found</p>";
      return;
    }

    data.forEach(item => {
      const poster = item.poster || "../../src/images/no_image.png";
      const title = item.title;
      const movieid = item.id;
      container.innerHTML += `
        <div class="col-12 d-flex align-items-center mb-3">
          <input type="checkbox" value="${movieid}" 
                 onchange="addHidden('${type2}', ${movieid}, '${title.replace(/'/g,"\\'")}')" />
          <img src="${poster}" class="movie-thumbnail me-3" width="50"/>
          <div><h5 class="text-white mb-1">${title}</h5></div>
        </div>`;
    });
  } catch (err) {
    container.innerHTML = "<p class='text-danger'>Error loading results</p>";
  }
}


function addHidden(type, id, name) {
  const form = document.querySelector("form");
  const cb = event.target;

  if (cb.checked) {
    const hiddenId = document.createElement("input");
    hiddenId.type = "hidden";
    hiddenId.name = (type === "movie" ? "movieselect[]" : "seriesselect[]");
    hiddenId.value = id;
    hiddenId.id = type+"-"+id;
    form.appendChild(hiddenId);

    const hiddenName = document.createElement("input");
    hiddenName.type = "hidden";
    hiddenName.name = (type === "movie" ? `moviename[${id}]` : `seriesname[${id}]`);
    hiddenName.value = name;
    hiddenName.id = type+"-name-"+id;
    form.appendChild(hiddenName);
  } else {
    document.getElementById(type+"-"+id)?.remove();
    document.getElementById(type+"-name-"+id)?.remove();
  }
}

       
</script>
</body>
</html>
