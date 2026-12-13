<footer class="site-footer">
© 2026 awendience — All rights reserved
</footer>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
  <a href="../index.php" class="nav-item">
    <span class="nav-icon">
      <img src="../src/images/icon/FiHome.svg" />
    </span>
    <span>Home</span>
  </a>

  <a href="./index.php" class="nav-item active">
    <span class="nav-icon">
      <img src="../src/images/icon/MdDescription.svg" />
    </span>
    <span>Subtext</span>
  </a>

  <!--<a href="#community" class="nav-item">-->
  <!--  <span class="nav-icon">-->
  <!--    <img src="../src/images/icon/MdOutlineGroup.svg" />-->
  <!--  </span>-->
  <!--  <span>Community</span>-->
  <!--</a>-->
<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
    $loginid = $_SESSION['id'];
    
    // Use prepared statement for secure session verification
    $rowlogin = getRow($conn, "SELECT * FROM signup WHERE id = ? LIMIT 1", [$loginid], 'i');
    
     $img2 = $rowlogin['profile_image'];
            if(isFullPath($img2)){
                $img2 = $img2;
            }else{
                $img2 = '../src/profile_images/' . $img2;
            }
            
     ?>
  <a href="../profilePage.php" class="nav-item">
    <span class="nav-icon">
      <!--<img src="<?php //echo $img2; ?>" />-->
       <img src="../src/images/icon/author-avatar.svg" />
    </span>
    <span><?php echo $rowlogin['first_name']; ?></span>
  </a>
  <?php }else{ ?>
  <a href="#" class="nav-item">
    <span class="nav-icon">
      <img src="../src/images/icon/author-avatar.svg" />
    </span>
    <span>User</span>
   </a>
  <?php } ?>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
 <script src="../src/js/swiper-bundle.min.js"></script>
    <script>
      var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 5,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
      });
    </script>

</body>
</html>