<!-- Menu -->
<?php include('partials/sidenav.php'); ?>

<?php if($title): ?>
<?php $topbarTitle = "<?php echo $title ?>"; include('partials/topbar.php'); ?>

<?php else: ?>
    
<?php include('partials/topbar.php'); ?>
<?php endif ?>
