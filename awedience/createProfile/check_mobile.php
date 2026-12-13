<?php
ob_start();
include_once('../includes/connect.php');
   if(isset($_POST['mobile'])){
    $mobile = $_POST['mobile'];

    // Prevent SQL injection
    $mobile = $dbc->real_escape_string($mobile);

    $sql = "SELECT id FROM signup WHERE mobile = '$mobile' LIMIT 1";
    $result = $dbc->query($sql);

    // if($result->num_rows > 0){
    //     echo "<span style='color:red;'>❌ Mobile number already exists</span>";
    // } else {
    //     echo "<span style='color:green;'>✅ Mobile number available</span>";
    // }
    
    
    if ($result && $result->num_rows > 0) {
        echo "<span style='color:red;'>❌ An existing account linked to this phone number already exists. Would you like to try logging in?</span>";
    }
}
?>