<?php
include_once('./connect.php');
function insertotp($user_id){
    // Generate 6-digit OTP
    $otp = random_int(100000, 999999);

    // Prepare SQL statement
    $sql = "INSERT INTO otp (user_id, otp_code) VALUES ($user_id, $otp)";
    $stmt = $conn->prepare($sql);

if ($stmt) {
    // Bind parameters and execute
    $stmt->bind_param("is", $user_id, $otp);
    
    if ($stmt->execute()) {
        echo "OTP $otp successfully inserted for user ID $user_id.";
    } else {
        echo "Error inserting OTP: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error preparing statement: " . $conn->error;
}
}










?>