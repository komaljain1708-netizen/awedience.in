<?php
$dbc = mysqli_connect("localhost", "root", "", "enigma")
	or die("Unable to select database");

session_start();

if (!(isset($_SESSION['Aname']))) {
	echo "Unauthorized Access";
	return;
}

$id = $_GET['id'];
$DelSql = "DELETE FROM `result` WHERE id=$id";
$res = mysqli_query($dbc, $DelSql);
if ($res) {
	header('location: ../../result.php');
} else {
	echo "Failed to delete";
}
?>