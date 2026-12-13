 <footer class="p-3 sticky-footer">
      <div class="container-xxl align-items-center gap-3" style="color: rgba(255, 255, 255, 0.85)">
        <a href="https://www.themoviedb.org" target="_blank" rel="noopener noreferrer" aria-label="TMDb"
          class="d-flex align-items-center text-decoration-none">
         <img src="src/images/tmdb_logo.svg" alt="themoviedb"/>
        </a>
        <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.65)">
          Awedience uses the TMDb API but is not endorsed or certified by
          TMDb.
        </p>
      </div>
    </footer>
<!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" ></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"></script>
  <script src="src/js/swiper-bundle.min.js"></script>
<script>
const loader = document.getElementById("pageLoader");

function showLoader() {
  loader.style.display = "flex";
}

function hideLoader() {
    // console.log("sssssss");
  loader.style.display = "none";
}

// Normal load
window.addEventListener("load", hideLoader);

// Back / Forward navigation fix
window.addEventListener("pageshow", hideLoader);


// function loadernew(){

//   const content = document.getElementById("pageContent");

//   loader.classList.add("fade-out");

//   setTimeout(() => {
//     loader.style.display = "none";
//     // content.classList.remove("hidden");
//   }, 800); 
// }
//   const loader = document.getElementById("pageLoader");
//   const content = document.getElementById("pageContent");

//   loader.classList.add("fade-out");

//   setTimeout(() => {
//     loader.style.display = "none";
//     content.classList.remove("hidden");
//   }, 600); // same as CSS transition
// });
</script>
    
  <script>
    
  var swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 10,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
    function openSearchOverlay() {
      document.getElementById("searchOverlay").style.display = "block";
      setTimeout(function () {
        document.getElementById("overlay-search-input").focus();
      }, 100);
    }
    function closeSearchOverlay() {
      document.getElementById("searchOverlay").style.display = "none";
      filterMovies(""); // Reset filter if needed
    }
  </script>
  
  <script>
      document.getElementById("typeEmailX-2").addEventListener("keypress", function(e) {
  if (!/[a-zA-Z0-9@._-]/.test(e.key)) {
    e.preventDefault();
    document.getElementById("emailError").innerText = "Only letters, numbers, @ . _ - allowed";
  } else {
    document.getElementById("emailError").innerText = "";
  }
});

// âœ… Password live validation (Uppercase + Lowercase + Number + Symbol, min 6 chars)
document.getElementById("typePasswordX-2").addEventListener("input", function() {
  let val = this.value;
  const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;
  if (!regex.test(val)) {
    document.getElementById("passError").innerText = "Must be â‰¥6 chars with Upper, Lower, Number, Symbol";
  } else {
    document.getElementById("passError").innerText = "";
  }
});
  </script>
  <script>
  document.getElementById('showPassword').addEventListener('change', function () {
    const passInput = document.getElementById('typePasswordX-2');
    passInput.type = this.checked ? 'text' : 'password';
  });
</script>

<script>
    
    function filterMovies(keyword) {
    keyword = keyword.toLowerCase();
    document
      .querySelectorAll(".tab-pane.active .col-4")
      .forEach(function (col) {
        const img = col.querySelector("img");
        const alt = img && img.alt ? img.alt.toLowerCase() : "";
        const src = img && img.src ? img.src.toLowerCase() : "";
        if (alt.includes(keyword) || src.includes(keyword)) {
          col.style.display = "";
        } else {
          col.style.display = "none";
        }
      });
    }
    
    function openSearchOverlay() {
    document.getElementById("searchOverlay").style.display = "block";
    setTimeout(function () {
      document.getElementById("overlay-search-input").focus();
    }, 100);
    }
    function closeSearchOverlay() {
    document.getElementById("searchOverlay").style.display = "none";
    filterMovies(""); // Reset filter if needed
    }
    </script>
    
<style>
/* Loader Full Screen */
#pageLoader {
  position: fixed;
  inset: 0;
  background: #000;
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  transition: opacity 0.6s ease;
}

/* Fade Out */
#pageLoader.fade-out {
  opacity: 0;
}

/* Loader Image */
#pageLoader img {
  width: 50px; /* change image size */
  animation: rotate 3s linear infinite;
}

/* Hide Content Initially */
.hidden {
  display: none;
}

</style>
<script>
let searchTimeout;

const searchInput = document.getElementById("overlay-search-input");
const searchResults = document.getElementById("searchResults");

searchInput.addEventListener("input", () => {
  const query = searchInput.value.trim();
  clearTimeout(searchTimeout);

  if (query.length < 2) {
    searchResults.innerHTML = "";
    return;
  }

  searchResults.innerHTML = "<p class='text-center text-white'>Searching...</p>";

  searchTimeout = setTimeout(() => {
    //   this.loadernew();
    fetch("api/fullsearch.php?q=" + encodeURIComponent(query))
      .then(res => res.text())   // ⬅️ receive HTML from PHP
      .then(html => {
        searchResults.innerHTML = html; // ⬅️ PRINT HTML HERE
      })
      .catch(() => {
        searchResults.innerHTML =
          "<p class='text-center text-danger'>Error fetching results</p>";
      });
  }, 500);
});
</script>

<script>
// const TMDB_API_KEY = "094bbb72ddc9ec1e4b3138b338da8c9f"; 
// const searchInput = document.getElementById("overlay-search-input");
// const searchResults = document.getElementById("searchResults");
// let searchTimeout = null;

// searchInput.addEventListener("input", () => {
//   const query = searchInput.value.trim();
//   clearTimeout(searchTimeout);

//   if (query.length < 2) {
//     searchResults.innerHTML = "";
//     return;
//   }

//   searchTimeout = setTimeout(() => {
//     searchTMDB(query);
//   }, 500);
// });


// function searchTMDB(query) {
//   searchResults.innerHTML = "<p class='text-center text-white'>Searching...</p>";

//   const apiKey = TMDB_API_KEY;
//   const lang = "en-US";

//   const movieUrl = `https://api.themoviedb.org/3/search/movie?include_adult=false&api_key=${apiKey}&language=${lang}&query=${encodeURIComponent(query)}`;
//   const tvUrl = `https://api.themoviedb.org/3/search/tv?include_adult=false&api_key=${apiKey}&language=${lang}&query=${encodeURIComponent(query)}`;
//   const personUrl = `https://api.themoviedb.org/3/search/person?include_adult=false&api_key=${apiKey}&language=${lang}&query=${encodeURIComponent(query)}`;

//   Promise.all([
//     fetch(movieUrl).then(res => res.json()),
//     fetch(tvUrl).then(res => res.json()),
//     fetch(personUrl).then(res => res.json())
//   ])
//     .then(([movieData, tvData, personData]) => {
//       searchResults.innerHTML = "";

//       let results = [
//         ...(movieData.results || []),
//         ...(tvData.results || []),
//         ...(personData.results || [])
//       ];

//     //   // ðŸš« REMOVE ALL adult content (movie, tv, actor)
//     //   results = results.filter(item => {
//     //     // Block if item itself is adult
//     //     if (item.adult === true) return false;

//     //     // Block persons with ANY adult content in their known_for list
//     //     if (item.known_for_department && item.known_for) {
//     //       const hasAdult = item.known_for.some(k => k.adult === true);
//     //       if (hasAdult) return false;
//     //     }

//     //     return true;
//     //   });

//   results = results.filter(item => {
//   // 1) Remove items explicitly marked adult
//   if (item.adult === true) return false;

//   // 2) Remove by genre (TMDB adult genre = 17)
//   if (item.genre_ids && item.genre_ids.includes(17)) return false;

//   // 3) Remove by suspicious keywords in title/overview
//   const adultWords = [
//     "adult", "porn", "xxx", "erotic", "sex", "18+", "hot", "b Grade", "b-grade"
//   ];

//   const text = (
//     (item.title || item.name || "") +
//     " " +
//     (item.overview || "")
//   ).toLowerCase();

//   if (adultWords.some(w => text.includes(w.toLowerCase()))) return false;

//   // 4) If PERSON → Remove if ANY known_for contains adult content
//   if (item.known_for && item.known_for.length > 0) {
//     const hasAdult = item.known_for.some(k => 
//       k.adult === true ||
//       (k.genre_ids && k.genre_ids.includes(17)) ||
//       adultWords.some(w =>
//         ((k.title || k.name || "") + " " + (k.overview || "")).toLowerCase().includes(w)
//       )
//     );

//     if (hasAdult) return false;
//   }

//   return true;
// });

//       // If no safe results left
//       if (results.length === 0) {
//         searchResults.innerHTML = "<p class='text-center text-muted'>No safe results found</p>";
//         return;
//       }

//       // Render results
//       results.forEach(item => {
//         const id = item.id;

//         // PERSON
//         if (item.known_for_department) {
//           const img = item.profile_path
//             ? `https://image.tmdb.org/t/p/w200${item.profile_path}`
//             : "src/images/default-avatar.jpg";

//           const col = document.createElement("div");
//           col.className = "col-4 mb-3";
//           col.innerHTML = `
//             <img src="${img}" class="rounded_circle_Search" alt="${item.name}" style="cursor:pointer;">
//             <small class="d-block text-center text-white mt-1 text-truncate" title="${item.name}">${item.name}</small>
//           `;

//           col.querySelector("img").addEventListener("click", () => {
//             window.location.href = "castDetail.php?id=" + id;
//           });

//           searchResults.appendChild(col);
//           return;
//         }

//         // MOVIE / TV
//         const title = item.title || item.name;
//         const poster = item.poster_path
//           ? `https://image.tmdb.org/t/p/w200${item.poster_path}`
//           : "";

//         if (!poster) return;

//         const type = item.media_type || (item.first_air_date ? "tv" : "movie");

//         const col = document.createElement("div");
//         col.className = "col-4 mb-3";
//         col.innerHTML = `
//           <img src="${poster}" class="img-fluid rounded shadow-sm" alt="${title}" style="cursor:pointer;">
//           <small class="d-block text-center text-white mt-1 text-truncate" title="${title}">${title}</small>
//         `;

//         col.querySelector("img").addEventListener("click", () => {
//           if (type === "tv") {
//             window.location.href = "seriesDetailPage.php?series_id=" + id;
//           } else {
//             window.location.href = "movieDetailPage.php?movie_id=" + id;
//           }
//         });

//         searchResults.appendChild(col);
//       });
//     })
//     .catch(() => {
//       searchResults.innerHTML = "<p class='text-center text-danger'>Error fetching results</p>";
//     });
// }




// function searchTMDB(query) {
//   searchResults.innerHTML = "<p class='text-center text-white'>Searching...</p>";
  
//   const apiKey = TMDB_API_KEY;
//   const lang = "en-US";
//   const movieUrl = `https://api.themoviedb.org/3/search/movie?api_key=${apiKey}&language=${lang}&query=${encodeURIComponent(query)}`;
//   const tvUrl = `https://api.themoviedb.org/3/search/tv?api_key=${apiKey}&language=${lang}&query=${encodeURIComponent(query)}`;
//     Promise.all([
//         fetch(movieUrl).then(res => res.json()),
//         fetch(tvUrl).then(res => res.json())
//       ])
//       .then(([movieData, tvData]) => {
//         searchResults.innerHTML = "";


// //   fetch(`https://api.themoviedb.org/3/search/movie?api_key=${TMDB_API_KEY}&language=en-US&query=${encodeURIComponent(query)}`)
// //     .then(res => res.json())
// //     .then(data => {
// //       searchResults.innerHTML = "";

//      const results = [
//           ...(movieData.results || []),
//           ...(tvData.results || [])
//         ];
    
//         if (results.length === 0) {
//           searchResults.innerHTML = "<p class='text-center text-muted'>No results found</p>";
//           return;
//         }
    
//         results.forEach(item => {
//           if (!item.poster_path) return;
    
//           const id = item.id;
//           const title = item.title || item.name;
//           const poster = `https://image.tmdb.org/t/p/w200${item.poster_path}`;
//           const type = item.media_type || (item.first_air_date ? "tv" : "movie");
          
//           const col = document.createElement("div");
//           col.className = "col-4 mb-3";
//           col.innerHTML = `
//             <img src="${poster}" class="img-fluid rounded shadow-sm" alt="${title}" style="cursor:pointer;">
//             <small class="d-block text-center text-white mt-1 text-truncate" title="${title}">${title}</small>
//           `;

//          col.querySelector("img").addEventListener("click", () => {
//         if (type === "tv") {
//           window.location.href = "seriesDetailPage.php?series_id=" + id;
//         } else {
//           window.location.href = "movieDetailPage.php?movie_id=" + id;
//         }
//       });

//       searchResults.appendChild(col);
//     });
//   })
//   .catch(() => {
//     searchResults.innerHTML = "<p class='text-center text-danger'>Error fetching results</p>";
//   });
// }

    //   data.results.forEach(item => {
    //     if (!item.poster_path) return;

    //     const id = item.id;
    //     const title = item.title || item.name;
    //     const poster = `https://image.tmdb.org/t/p/w200${item.poster_path}`;
    //     const type = item.media_type;

    //     const col = document.createElement("div");
    //     col.className = "col-4 mb-3";
    //     col.innerHTML = `
    //       <img src="${poster}" class="img-fluid rounded shadow-sm" alt="${title}" style="cursor:pointer;">
    //       <small class="d-block text-center text-white mt-1 text-truncate" title="${title}">${title}</small>
    //     `;

    //     col.querySelector("img").addEventListener("click", () => {
    //     //   if (type === "tv") {
    //     //     window.location.href = "seriesDetailPage.php?series_id=" + id;
    //     //   } else {
    //         window.location.href = "movieDetailPage.php?movie_id=" + id;
    //     //  }
    //     });

    //     searchResults.appendChild(col);
    //   });
    // })
    // .catch(() => {
    //   searchResults.innerHTML = "<p class='text-center text-danger'>Error fetching results</p>";
    // });
// }
</script>