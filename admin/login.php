<?php
include_once('./connect.php');

if(!empty($email) && !empty($password)){
    
    $query1 = "SELECT * FROM $table where email='$email' and pass='$password' and isaccess = 1";
    $exe = mysqli_query($dbc, $query1);
    $exe1 = mysqli_num_rows($exe);
    if ($exe1 > 0) {

    	$row = $exe->fetch_assoc();
    	$_SESSION['username'] = $row["email"];
    	$_SESSION['userid'] = $row["id"];
    	$_SESSION['access'] = $row["isaccess"];
    	if ($row["access"] == "") {
    		$_SESSION['access'] = "0";
    	}
	    header('location: home.php');
    } else {
    	echo "<script>alert(\"Invalid Credentials\")</script>";
    }
    mysqli_close($dbc);
}else{
    echo "Please enter the Username and password";
}
?>