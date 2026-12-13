
 <footer class="p-3">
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

// ✅ Password live validation (Uppercase + Lowercase + Number + Symbol, min 6 chars)
document.getElementById("typePasswordX-2").addEventListener("input", function() {
  let val = this.value;
  const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;
  if (!regex.test(val)) {
    document.getElementById("passError").innerText =
      "Must be ≥6 chars with Upper, Lower, Number, Symbol";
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
<script>
const TMDB_API_KEY = "094bbb72ddc9ec1e4b3138b338da8c9f"; 
const searchInput = document.getElementById("overlay-search-input");
const searchResults = document.getElementById("searchResults");
let searchTimeout = null;

searchInput.addEventListener("input", () => {
  const query = searchInput.value.trim();
  clearTimeout(searchTimeout);

  if (query.length < 2) {
    searchResults.innerHTML = "";
    return;
  }

  searchTimeout = setTimeout(() => {
    searchTMDB(query);
  }, 500);
});

function searchTMDB(query) {
  searchResults.innerHTML = "<p class='text-center text-white'>Searching...</p>";

  fetch(`https://api.themoviedb.org/3/search/multi?api_key=${TMDB_API_KEY}&language=en-US&query=${encodeURIComponent(query)}`)
    .then(res => res.json())
    .then(data => {
      searchResults.innerHTML = "";

      if (!data.results || data.results.length === 0) {
        searchResults.innerHTML = "<p class='text-center text-muted'>No results found</p>";
        return;
      }

      data.results.forEach(item => {
        if (!item.poster_path) return;

        const id = item.id;
        const title = item.title || item.name;
        const poster = `https://image.tmdb.org/t/p/w200${item.poster_path}`;
        const type = item.media_type;

        const col = document.createElement("div");
        col.className = "col-4 mb-3";
        col.innerHTML = `
          <img src="${poster}" class="img-fluid rounded shadow-sm" alt="${title}" style="cursor:pointer;">
          <small class="d-block text-center text-white mt-1 text-truncate" title="${title}">${title}</small>
        `;

        col.querySelector("img").addEventListener("click", () => {
        //   if (type === "tv") {
        //     window.location.href = "seriesDetailPage.php?series_id=" + id;
        //   } else {
            window.location.href = "movieDetailPage.php?movie_id=" + id;
        //  }
        });

        searchResults.appendChild(col);
      });
    })
    .catch(() => {
      searchResults.innerHTML = "<p class='text-center text-danger'>Error fetching results</p>";
    });
}
</script>
