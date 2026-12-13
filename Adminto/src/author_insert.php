<?php
ob_start();
include('includes/connect.php');

if(isset($_POST['submit'])){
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


    $profile_img = '';
    if(!empty($_FILES['profile_img']['name'])){
        $upload_dir = __DIR__ . '/src/uploads/blog/';
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
        $profile_img = time() . '_author.' . $ext;
        move_uploaded_file($_FILES['profile_img']['tmp_name'], $upload_dir . $profile_img);
    }

    $added_date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO blog_author SET
        first_name = '$first_name',
        last_name = '$last_name',
        display_name = '$display_name',
        gender = '$gender',
        dob = '$dob',
        country = '$country',
        profile_img = '$profile_img',
        email_id = '$email_id',
        facebook = '$facebook',
        youtube = '$youtube',
        twitter = '$twitter',
        instagram = '$instagram',
        awedience = '$awedience',
        medium = '$medium',
        linkedin = '$linkedin',
        bio = '$bio',
        added_date = '$added_date'
    ";

    if(mysqli_query($dbc, $sql)){
        header('Location: /Adminto/src/authors_list.php?msg=added');
        exit;
    }

    echo 'Error: ' . mysqli_error($dbc);
    exit;
}

header('Location: authors_list.php');
exit;
?>
