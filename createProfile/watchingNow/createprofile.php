<?php 
ob_start();
include_once('../../includes/connect.php');

if (isset($_SESSION['signup'])) {
    $username = sanitizeInput($_SESSION['signup']['username'] ?? '');
    $firstname = sanitizeInput($_SESSION['signup']['firstname'] ?? '');
    $lastname = sanitizeInput($_SESSION['signup']['lastname'] ?? '');
    $email = sanitizeInput($_SESSION['signup']['email'] ?? '');
    $mobile = sanitizeInput($_SESSION['signup']['mobile'] ?? '');
    $dob = sanitizeInput($_SESSION['signup']['dob'] ?? '');
    $password = hashPassword($_SESSION['signup']['password'] ?? ''); // Hash password
    $bio = sanitizeInput($_SESSION['signup']['bio'] ?? '');
    $create_date = date("Y-m-d H:i:s"); 
    // $profile = ($_SESSION['signup']['profileimg']) ? sanitizeInput($_SESSION['signup']['profileimg']) : '';
    // $cover = ($_SESSION['signup']['coverimg']) ? sanitizeInput($_SESSION['signup']['coverimg']) : '';
    
    // Generate email verification token
    $token = bin2hex(random_bytes(32));
    
    // Use prepared statement for secure INSERT
    $success = executeQuery(
        $dbc,
        "INSERT INTO signup 
            (username, first_name, last_name, email, password, dob, mobile, status, bio, verify_token, create_date, update_date, delete_status)
        VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [$username, $firstname, $lastname, $email, $password, $dob, $mobile, 0, $bio, $token, $create_date, $create_date, 0],
        'sssssssissssi'
    );
    
    if ($success) {
        $last_id = getLastInsertId($dbc);
        $_SESSION['id'] = $last_id;
        
        // Build verification link with localhost URL
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $verify_link = SITE_URL . 'verify.php?token=' . $token;
        
        $to = $email;
        $subject = "🎬 Welcome to Awedience – Verify Your Email";
        
        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: Awedience <no-reply@awedience.in>" . "\r\n";

        $message = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Awedience</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" style="background:#ffffff; padding:30px; border-radius:8px;">
                    <tr>
                        <td>
                            <h2 style="color:#000;">🎬 Welcome to Awedience – your filmy alter ego awaits!</h2>

                            <p>Hey there, superstar! 🌟</p>

                            <p>
                                You\'ve just entered <b>Awedience</b> – your very own stage in the world of movies and shows.
                            </p>

                            <p>Here, you can:</p>
                            <ul>
                                <li>🍿 Build your filmy profile</li>
                                <li>🎞️ Add movies & series to your Watchlist</li>
                                <li>🔍 Discover what\'s trending & worth watching</li>
                            </ul>

                            <p>
                                But first — let\'s make it official.  
                                Verify your email so we know it\'s really you.
                            </p>

                            <p style="text-align:center; margin:30px 0;">
                                <a href="'.$verify_link.'" 
                                   style="background:#000; color:#fff; padding:14px 25px; 
                                          text-decoration:none; border-radius:5px; display:inline-block;">
                                   Verify your email
                                </a>
                            </p>

                            <p>
                                Welcome to Awedience — where you\'re not just a viewer, you\'re the vibe.
                            </p>

                            <p>– The Awedience Crew 🎥</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
        mail($to, $subject, $message, $headers);

        // Insert favorite movies using prepared statements
        $movie = $_SESSION['signup']['movie'] ?? [];
        foreach($movie as $movie_id){
            $movie_id = (int)$movie_id; // Ensure integer
            executeQuery(
                $dbc,
                "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`, `status`, `create_date`, `action`) VALUES (?, 'movie', ?, ?, 'active', ?, 'watchlist')",
                [$last_id, $movie_id, $movie_id, $create_date],
                'iiis'
            );
        }
        
        // Insert favorite series using prepared statements
        $series = $_SESSION['signup']['series'] ?? [];
        foreach($series as $series_id){
            $series_id = (int)$series_id; // Ensure integer
            executeQuery(
                $dbc,
                "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`, `status`, `create_date`) VALUES (?, 'series', ?, ?, 'active', ?)",
                [$last_id, $series_id, $series_id, $create_date],
                'iiis'
            );
        }
        
        // Insert favorite actors using prepared statements
        $actor = $_SESSION['signup']['actor'] ?? [];
        foreach($actor as $actor_id){
            $actor_id = (int)$actor_id; // Ensure integer
            executeQuery(
                $dbc,
                "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`, `status`, `create_date`) VALUES (?, 'actor', ?, ?, 'active', ?)",
                [$last_id, $actor_id, $actor_id, $create_date],
                'iiis'
            );
        }
        
        header("Location: ../../profilePage.php");
        exit;
    } else {
        die("Error creating account. Please try again.");
    }
}
?>
<!--        $to = $email;-->
<!--        $subject = "🎬 Welcome to Awedience – Verify Your Email";-->
        
<!--        $headers  = "MIME-Version: 1.0" . "\r\n";-->
<!--        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";-->
<!--        $headers .= "From: Awedience <no-reply@awedience.in>" . "\r\n";-->

       
<!--       $message = '-->
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <title>Welcome to Awedience</title>-->
<!--</head>-->
<!--<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">-->
<!--    <table width="100%" cellpadding="0" cellspacing="0">-->
<!--        <tr>-->
<!--            <td align="center">-->
<!--                <table width="600" style="background:#ffffff; padding:30px; border-radius:8px;">-->
                
                 <!-- HEADER IMAGE -->
<!--                    <tr>-->
<!--                           <td>-->
<!--                            <img src="' . SITE_URL . 'src/images/welcome_banner.png"-->
<!--                                 alt="Welcome to Awedience"-->
<!--                                 width="600"-->
<!--                                 style="display:block; width:100%; max-width:600px;">-->
<!--                            <img src="' . SITE_URL . 'src/images/awedience_email.png"-->
<!--                                 alt="Welcome to Awedience"-->
<!--                                 width="600"-->
<!--                                 style="display:block; width:100%; max-width:600px;">-->
<!--                                 <br>-->
                            
<!--                        </td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td>-->
<!--                            <h2 style="color:#000;">🎬 Welcome to Awedience – your filmy alter ego awaits!</h2>-->

<!--                            <p>Hey there, superstar! 🌟</p>-->

<!--                            <p>-->
<!--                                You’ve just entered <b>Awedience</b> – your very own stage in the world of movies and shows.-->
<!--                            </p>-->

<!--                            <p>Here, you can:</p>-->
<!--                            <ul>-->
<!--                                <li>🍿 Build your filmy profile</li>-->
<!--                                <li>🎞️ Add movies & series to your Watchlist</li>-->
<!--                                <li>🔍 Discover what’s trending & worth watching</li>-->
<!--                            </ul>-->

<!--                            <p>-->
<!--                                But first — let’s make it official.  -->
<!--                                Verify your email so we know it’s really you.-->
<!--                            </p>-->

<!--                            <p style="text-align:center; margin:30px 0;">-->
<!--                                <a href="'.$verify_link.'" -->
<!--                                   style="background:#000; color:#fff; padding:14px 25px; -->
<!--                                          text-decoration:none; border-radius:5px; display:inline-block;">-->
<!--                                   Verify your email-->
<!--                                </a>-->
<!--                            </p>-->

<!--                            <p>-->
<!--                                Welcome to Awedience — where you’re not just a viewer, you’re the vibe.-->
<!--                            </p>-->

<!--                            <p>– The Awedience Crew 🎥</p>-->
<!--                        </td>-->
<!--                    </tr>-->
<!--                </table>-->
<!--            </td>-->
<!--        </tr>-->
<!--    </table>-->
<!--</body>-->
<!--</html>';-->
<!--mail($to, $subject, $message, $headers);-->


<!--    $movie = $_SESSION['signup']['movie'];-->
<!--    foreach($movie as $movie){-->
<!--        $sql2 = "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`,`status`, `create_date`,`action`) VALUES ('$last_id', 'movie' , '$movie' ,'$movie' ,'active', '$create_date', 'watchlist')";-->
<!--        mysqli_query($dbc, $sql2);-->
<!--    }-->
<!--    $series = $_SESSION['signup']['series'];-->
<!--    foreach($series as $series){-->
<!--        $sql2 = "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`, `status`, `create_date`) VALUES ('$last_id', 'series' , '$series' , '$series','active', '$create_date')";-->
<!--        mysqli_query($dbc, $sql2);-->
<!--    }-->
<!--    $actor = $_SESSION['signup']['actor'];-->
<!--    foreach($actor as $actor){-->
<!--        $sql2 = "INSERT INTO user_favorites (`user_id`, `type`, `type_id`, `tmdb_id`, `status`, `create_date`)  VALUES ('$last_id', 'actor' , '$actor', '$actor' ,'active', '$create_date')";-->
<!--        mysqli_query($dbc, $sql2);-->
<!--    }-->
<!--    // session_destroy(); // ends the session completely-->
<!--    header("Location: ../../profilePage.php");-->
<!--    exit;-->
<!--}-->
<!--?>-->