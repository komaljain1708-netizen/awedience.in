<?php 
date_default_timezone_set("Asia/Kolkata");
session_start();
// Database Configuration
$host = "localhost";
$dbuser = "bharatso_root"; // Change this to your MySQL username
$dbpass = "h3u!j?O{i*keTJ;B"; // Change this to your MySQL password (empty for XAMPP default)
$dbase = "bharatso_awedience"; // Ensure this database exists

// Connect to database with socket path for XAMPP

$dbc = mysqli_connect($host, $dbuser, $dbpass, $dbase);

$appRootPath = str_replace('\\', '/', realpath(__DIR__ . '/../../..'));
$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$base_path = '/';
if ($documentRoot && strpos($appRootPath, $documentRoot) === 0) {
    $base_path = substr($appRootPath, strlen($documentRoot));
    $base_path = '/' . trim($base_path, '/') . '/';
    if ($base_path === '//') {
        $base_path = '/';
    }
}

define('BASE_URL', $base_path);
// define('SITE_URL', $protocol . $host . $base_path);

define('API', SITE_URL . 'api/getData.php');
define('APIIMG', 'http://image.tmdb.org/t/p/w500');
define('MOVIEPATH', SITE_URL . 'src/movie_images/');
define('SERIESPATH', SITE_URL . 'src/series_images/');
define('ACTORPATH', SITE_URL . 'src/actors_images/');
define('COVERPATH', SITE_URL . 'src/cover_images/');
define('PROFILEPATH', SITE_URL . 'src/profile_images/');
define('USERERRORMSG', 'Invaild credentials ! Please Enter vaild Username and password');
define('NOTFOUND', 'No Data Found');

if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
    $loginid = $_SESSION['id'];
    $_SESSION['login'] = 'yes';
    $session_lifetime = 1000;
    // $query = "SELECT * FROM signup WHERE id='$loginid'";
    // $resultlogin = mysqli_query($dbc, $query);
    // if (mysqli_num_rows($resultlogin) > 0) {
    //     $rowlogin = mysqli_fetch_assoc($resultlogin);
    // }
}

if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    $_SESSION = [];
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// session_start();

// Session lifetime in seconds (e.g., 60 sec = 1 min)
// $session_lifetime = 6000;

// if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $session_lifetime)) {
//     // Session expired
//     session_unset();     // clear session
//     session_destroy();   // destroy session
//     echo "<script>alert('Your session has expired. Please log in again.'); window.location.href='index.php';</script>";
//     exit;
// }

// $_SESSION['LAST_ACTIVITY'] = time(); // update last activity time


function isFullPath($image) {
    return preg_match('/^(https?:\/\/|\/)/i', $image);
}
?>

