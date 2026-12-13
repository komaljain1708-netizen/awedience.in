<footer class="site-footer">
© 2026 awendience — All rights reserved
</footer>

<!-- Bottom Navigation -->
<nav class="bottom-nav py-0">
  <a href="<?php echo rtrim(BASE_URL, '/'); ?>/index.php" class="nav-item" style="gap:0;">
    <span class="nav-icon">
      <img src="<?php echo rtrim(BASE_URL, '/'); ?>/src/images/icon/FiHome.svg" />
    </span>
    <span>Home</span>
  </a>

        <a href="/subtext/" class="nav-item active" style="gap:0;">

    <span class="nav-icon">
      <img src="<?php echo rtrim(BASE_URL, '/'); ?>/src/images/icon/MdDescription.svg" />
    </span>
    <span>subtext</span>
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
    } else {
        $img2 = rtrim(BASE_URL, '/') . '/src/profile_images/' . $img2;
    }
?>
    
    <a href="<?php echo rtrim(BASE_URL, '/'); ?>/profilePage.php" class="nav-item" style="gap:0;">
        <span class="nav-icon">
            
              
             
            <img src="<?php echo $img2; ?>"
        alt="mdo" width="30" height="30" class="rounded-circle" />
            <!--<img src="../src/images/icon/author-avatar.svg" />-->
        </span>
        <span><?php echo $rowlogin['username']; ?></span>
    </a>

<?php } else { ?>

    <a href="<?php echo rtrim(BASE_URL, '/'); ?>/index.php" 
       class="nav-item"
       onclick="alert('Please login first!');" style="gap:0;">
       
        <span class="nav-icon gy-0">
            <img src="<?php echo rtrim(BASE_URL, '/'); ?>/src/images/icon/author-avatar.svg" />
        </span>

        <span>User</span>
    </a>

<?php } ?>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="<?php echo rtrim(BASE_URL, '/'); ?>/src/js/swiper-bundle.min.js"></script>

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
    
<a href="javascript:void(0);"
class="nav-item"
onclick="alert('Please login first!'); window.location.href='../login.php';">