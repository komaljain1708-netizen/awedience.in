<?php
include_once('./connect.php');

$email = $_POST['username'];
$password = $_POST['password'];
if(!empty($email) && !empty($password)){
    
$query1 = "SELECT * FROM $table where email='$email' and pass='$password' and status = 1";
$exe = mysqli_query($dbc, $query1);
$exe1 = mysqli_num_rows($exe);
if ($exe1 > 0) {
    // session_start();
    $row = mysqli_fetch_assoc($exe);
    // print_r($row);
	$_SESSION['email'] = $row["email"];
	$_SESSION['username'] = $row["username"];
	$_SESSION['userid'] = $row["id"];
	$_SESSION['access'] = $row["status"];
	$_SESSION['role'] = $row['role_id'];
	if ($row["status"] == "") {
		$_SESSION['access'] = "0";
	}
	$host = $_SERVER['HTTP_HOST'];
// 	print_r($_SESSION);
echo '<script>window.location.href = "../home.php";</script>';
	header("Location: ../home.php"); 
	exit;
} else {
//	echo "<script>alert(\"Invalid Credentials\")</script>";
	header('Location: ../index.php');
	exit;
//	return false;
}
}else{
    echo "Please enter the Username and password";
    header('location: ../index.php');
  //  return false;
}
?>