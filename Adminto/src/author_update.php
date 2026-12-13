<?php
ob_start();
include('includes/connect.php');

if(isset($_POST['submit'])){
    $id = (int)$_POST['id'];
    $first_name  = mysqli_real_escape_string($dbc, trim($_POST['first_name']));
    $last_name   = mysqli_real_escape_string($dbc, trim($_POST['last_name']));
    $display_name = mysqli_real_escape_string($dbc, trim($_POST['display_name']));
    $email_id    = mysqli_real_escape_string($dbc, trim($_POST['email_id']));
    $gender      = mysqli_real_escape_string($dbc, trim($_POST['gender']));
    $dob         = $_POST['dob'] ?? '';
    $country     = mysqli_real_escape_string($dbc, trim($_POST['country']));
    $facebook    = mysqli_real_escape_string($dbc, trim($_POST['facebook']));
    $youtube     = mysqli_real_escape_string($dbc, trim($_POST['youtube']));
    $twitter     = mysqli_real_escape_string($dbc, trim($_POST['twitter']));
    $instagram   = mysqli_real_escape_string($dbc, trim($_POST['instagram']));
    $awedience      = mysqli_real_escape_string($dbc, trim($_POST['awedience']));
    $medium      = mysqli_real_escape_string($dbc, trim($_POST['medium']));
    $linkedin      = mysqli_real_escape_string($dbc, trim($_POST['linkedin']));
    $bio  = mysqli_real_escape_string($dbc, $_POST['bio']);


    $sql = "UPDATE blog_author SET
        first_name = '$first_name',
        last_name = '$last_name',
        display_name = '$display_name',
        gender = '$gender',
        dob = '$dob',
        country = '$country',
        email_id = '$email_id',
        facebook = '$facebook',
        youtube = '$youtube',
        twitter = '$twitter',
        instagram = '$instagram',
        awedience = '$awedience',
        medium = '$medium',
        bio = '$bio',
        linkedin = '$linkedin'";

    if(!empty($_FILES['profile_img']['name'])){
        $upload_dir = __DIR__ . '/src/uploads/blog/';
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
        $profile_img = time() . '_author.' . $ext;
        move_uploaded_file($_FILES['profile_img']['tmp_name'], $upload_dir . $profile_img);
        $sql .= ", profile_img = '$profile_img'";
    }

    $sql .= " WHERE id = '$id'";

    mysqli_query($dbc, $sql);
    header('Location: /Adminto/src/authors_list.php');
    exit;
}

header('Location: authors_list.php');
exit;
?>
