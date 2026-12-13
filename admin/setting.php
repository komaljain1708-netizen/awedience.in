<?php
include_once('templates/connect.php');
if (!isset($_SESSION['username'])) {
    header('location: index.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon"
        href="https://www.google.com/url?sa=i&url=https%3A%2F%2Fen.wikipedia.org%2Fwiki%2FMadras_Institute_of_Technology&psig=AOvVaw24Hw_au4PBbWiMiHhdyvE4&ust=1666952722381000&source=images&cd=vfe&ved=0CA0QjRxqFwoTCKCDkfuYgPsCFQAAAAAdAAAAABAE"
        type="image/x-icon">

    <title>Awedience | Setting</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"
        integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous">
        </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous">
        </script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">

    <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $server; ?>css/style.css">

    <!-- Latest compiled and minified JavaScript -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
        </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
        </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
        integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous">
        </script>

    <?php
    include_once('./templates/sidebar.php');
    ?>

    <?php
    $dbc = mysqli_connect($host, $dbuser, $dbpass, $dbase)
        or die("Unable to select database");
   
        $SelSql = "SELECT * FROM `setting` WHERE id=1";
        $res = mysqli_query($dbc, $SelSql);
        $r = mysqli_fetch_assoc($res);

    if (isset($_POST) & !empty($_POST)) {
        $mobile_no = ($_POST['mobile_no']);
        $ank = ($_POST['ank']);
        $final_ank = ($_POST['final_ank']);
        $top_gusser1 = ($_POST['top_gusser1']);
        $top_gusser2 = ($_POST['top_gusser2']);
        $top_gusser3 = ($_POST['top_gusser3']);
        $top_gusser4 = ($_POST['top_gusser4']);
        $top_gusser5 = ($_POST['top_gusser5']);
        $fast_res1 = ($_POST['fast_res1']);
        $fast_res2 = ($_POST['fast_res2']);
        $fast_res3 = ($_POST['fast_res3']);
        $fast_res4 = ($_POST['fast_res4']);
        $fast_res5 = ($_POST['fast_res5']);



         $query = "UPDATE `setting` SET mobile_no='$mobile_no', ank='$ank', final_ank='$final_ank', top_gusser1='$top_gusser1', top_gusser2='$top_gusser2', top_gusser3='$top_gusser3', top_gusser4='$top_gusser4', top_gusser5='$top_gusser5', fast_res1='$fast_res1' ,fast_res2='$fast_res2',fast_res3='$fast_res3',fast_res4='$fast_res4',fast_res5='$fast_res5' WHERE id= 1";
        $res = mysqli_query($dbc, $query);
        if ($res) {
            header('location: ../../setting.php');
        } else {
            $fmsg = "Failed to Insert data.";
            print_r($res);
        }
    }
    ?>
    <br><br>
    
    <div class="container">

<?php if (isset($fmsg)) { ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $fmsg; ?>
    </div>
<?php } ?>
<form method="post" style="margin-left: 20px" enctype="multipart/form-data">
<div class="form-group">
    <label>Mobile number</label>
    <input type="text" class="form-control" name="mobile_no" value="<?php echo $r['mobile_no']; ?>" required />
</div>
<div class="form-group">
        <label>ANK</label>
        <input type="text" class="form-control" name="ank" value="<?php echo $r['ank']; ?>" required />
</div>
<div class="form-group">
        <label>Final ANK</label>
        <input type="text" class="form-control" name="final_ank" value="<?php echo $r['final_ank']; ?>" required />
</div>
<div class="form-group">
        <label>Top Gusser1</label>
        <input type="text" class="form-control" name="top_gusser1" value="<?php echo $r['top_gusser1']; ?>" required />
</div>
<div class="form-group">
        <label>Top Gusser2</label>
        <input type="text" class="form-control" name="top_gusser2" value="<?php echo $r['top_gusser2']; ?>" required />
</div>
<div class="form-group">
        <label>Top Gusser3</label>
        <input type="text" class="form-control" name="top_gusser3" value="<?php echo $r['top_gusser3']; ?>" required />
</div>
<div class="form-group">
        <label>Top Gusser4</label>
        <input type="text" class="form-control" name="top_gusser4" value="<?php echo $r['top_gusser4']; ?>" required />
</div>
<div class="form-group">
        <label>Top Gusser5</label>
        <input type="text" class="form-control" name="top_gusser5" value="<?php echo $r['top_gusser5']; ?>" required />
</div>
<div class="form-group">
        <label>Fast Result1</label>
        <input type="text" class="form-control" name="fast_res1" value="<?php echo $r['fast_res1']; ?>" required />
</div>
<div class="form-group">
        <label>Fast Result2</label>
        <input type="text" class="form-control" name="fast_res2" value="<?php echo $r['fast_res2']; ?>" required />
</div>
<div class="form-group">
        <label>Fast Result3</label>
        <input type="text" class="form-control" name="fast_res3" value="<?php echo $r['fast_res3']; ?>" required />
</div>
<div class="form-group">
        <label>Fast Result4</label>
        <input type="text" class="form-control" name="fast_res4" value="<?php echo $r['fast_res4']; ?>" required />
</div>
<div class="form-group">
        <label>Fast Result5</label>
        <input type="text" class="form-control" name="fast_res5" value="<?php echo $r['fast_res5']; ?>" required />
</div>
   
<input type="submit" class="btn btn-primary" value="Update" />
</form>
</div>
    </div>
    <div class="col-lg-3"></div>
    </div>
    </div>
    </section>


    <?php
    include_once('./templates/footer.php');
    ?>
    </body>
    