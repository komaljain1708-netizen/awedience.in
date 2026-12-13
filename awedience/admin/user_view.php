<?php
include_once('templates/connect.php');
if (!isset($_SESSION['username'])) {
    header('location: index.php');
}
if(isset($_GET['userid']) && $_GET['userid'] != ''){
    $userid = $_GET['userid'];
}
$host = $_SERVER['HTTP_HOST'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon"
        href="https://www.google.com/url?sa=i&url=https%3A%2F%2Fen.wikipedia.org%2Fwiki%2FMadras_Institute_of_Technology&psig=AOvVaw24Hw_au4PBbWiMiHhdyvE4&ust=1666952722381000&source=images&cd=vfe&ved=0CA0QjRxqFwoTCKCDkfuYgPsCFQAAAAAdAAAAABAE"
        type="image/x-icon">

    <title>Awedience | User Details</title>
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
    $SelSqluser = "SELECT * FROM `signup` WHERE id =" . $userid;
        $resuser = mysqli_query($dbc, $SelSqluser);
        $ruser = mysqli_fetch_assoc($resuser);
        $SelSql = "SELECT * FROM `user_favorites` WHERE user_id =" . $userid;
        $res = mysqli_query($dbc, $SelSql);
        $sqltesti = "SELECT * FROM `user_testimonial` WHERE user_id =" . $userid;
        $testi = mysqli_query($dbc, $sqltesti);
        
    ?>
    <br><br>
    
    <div class="container">

<?php if (isset($fmsg)) { ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $fmsg; ?>
    </div>
<?php } ?><br><br>
<div class="container my-4">
    <div class="form-group">
        <label>User Details</label>

    </div>
    <div class="p-4 bg-white shadow-sm rounded">
        <table width="100%">
            <tr>
                <td>
                    <strong>Username</strong>
                </td>
                <td>
                    <?php echo $ruser['username']; ?>
                </td>
                <td>
                    <strong>Email</strong>
                </td>
                <td>
                    <?php echo $ruser['email']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <strong>Mobile</strong>
                </td>
                <td>
                    <?php echo $ruser['mobile']; ?>
                </td>
                <td>
                    <strong>Created Date</strong>
                </td>
                <td>
                    <?php echo $ruser['create_date']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <strong>Status</strong>
                </td>
                <td>
                    <?php echo ($ruser['status'] == 1) ? 'Active' : 'Inactive'; ?>
                </td>
                <td>
                    <strong>Profile Image</strong>
                </td>
                <td>
                    <img src="<?php $host . 'userprofile/'. $ruser['profile_image'] ?>" width='100px' height='100px'/>
                </td>
            </tr>
            <tr><th>User profile Complete</th></tr>
        </table>
    </div>
</div>
<div class="container my-4">
    <div class="form-group">
        <label>User Favorites</label>

    </div>
    <div class="p-4 bg-white shadow-sm rounded">
        <table width="100%" class="table table-bordered">
            <tr>
                <th>
                   Type
                </th>
                <th>
                   Name
                </th>
                <th>
                   Status
                </th>
            </tr>
            <?php 
            while($r = mysqli_fetch_assoc($res)){
                ?>
                <tr>
                    <td><?php echo $r['type']; ?></td>
                    <td><?php echo $r['type_id']; ?></td>
                    <td><?php echo $r['status']; ?></td>
                </tr>
                <?php
            }
            ?>
            </table>
    </div>
</div>
<div class="container my-4">
    <div class="form-group">
        <label>User Favorites</label>

    </div>
    <div class="p-4 bg-white shadow-sm rounded">
        <table width="100%" class="table table-bordered">
            <tr>
                <th>
                   Type
                </th>
                <th>
                   Name
                </th>
                <th>
                   Status
                </th>
            </tr>
            <?php 
            while($r = mysqli_fetch_assoc($res)){
                ?>
                <tr>
                    <td><?php echo $r['type']; ?></td>
                    <td><?php echo $r['type_id']; ?></td>
                    <td><?php echo $r['status']; ?></td>
                </tr>
                <?php
            }
            ?>
            </table>
    </div>
</div>
<div class="container my-4">
    <div class="form-group">
        <label>User Testimonial</label>

    </div>
    <div class="p-4 bg-white shadow-sm rounded">
        <table width="100%" class="table table-bordered">
            <tr>
                <th>
                    Testimonial
                </th>
                <th>
                   Type
                </th>
                <th>
                   Name
                </th>
                <th>
                   Status
                </th>
            </tr>
            <?php 
            while($r = mysqli_fetch_assoc($testi)){
                ?>
                <tr>
                    <td><?php echo $r['testimonial']; ?></td>
                    <td><?php echo $r['watch_type']; ?></td>
                    <td><?php echo $r['watch_id']; ?></td>
                    <td><?php echo $r['status']; ?></td>
                </tr>
                <?php
            }
            ?>
            </table>
    </div>
</div>
<div class="container my-4">
    <div class="form-group">
        <label>User Favorites</label>

    </div>
    <div class="p-4 bg-white shadow-sm rounded">
        <table width="100%" class="table table-bordered">
            <tr>
                <th>
                   Type
                </th>
                <th>
                   Name
                </th>
                <th>
                   Status
                </th>
            </tr>
            <?php 
            while($r = mysqli_fetch_assoc($res)){
                ?>
                <tr>
                    <td><?php echo $r['type']; ?></td>
                    <td><?php echo $r['type_id']; ?></td>
                    <td><?php echo $r['Status']; ?></td>
                </tr>
                <?php
            }
            ?>
            </table>
    </div>
</div>
    <div class="col-lg-3"></div>
    </div>


    <?php
    include_once('./templates/footer.php');
    ?>
    </body>
    