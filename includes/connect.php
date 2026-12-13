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
//$dbc = mysqli_connect($host, $dbuser, $dbpass, $dbase, 3306, '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');

// Check connection
if (!$dbc) {
    die("Database Connection Failed: " . mysqli_connect_error() . 
        "<br/>Please ensure:<br/>1. MySQL is running<br/>2. Database 'awedience' exists<br/>3. Credentials are correct");
}

// Set character set to UTF-8
mysqli_set_charset($dbc, "utf8");

// Include security functions
require_once(__DIR__ . '/security.php');

// API and URL helpers
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

$appRootPath = str_replace('\\', '/', realpath(__DIR__ . '/..'));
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
define('SITE_URL', $protocol . $host . $base_path);

define('API', SITE_URL . 'api/getData.php');
define('APIIMG', 'http://image.tmdb.org/t/p/w500');
define('MOVIEPATH', SITE_URL . 'src/movie_images/');

/** Build the canonical SEO-friendly URL for a TMDB movie. */
function movie_url($title, $movieId) {
    $slug = strtolower(trim((string) $title));
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim($slug, '-');

    return rtrim(BASE_URL, '/') . '/movies/' . rawurlencode($slug ?: 'movie') . '-' . (int) $movieId;
}
define('SERIESPATH', SITE_URL . 'src/series_images/');
define('ACTORPATH', SITE_URL . 'src/actors_images/');
define('COVERPATH', SITE_URL . 'src/cover_images/');
define('PROFILEPATH', SITE_URL . 'src/profile_images/');
define('USERERRORMSG', 'Invalid credentials! Please enter valid username and password');
define('NOTFOUND', 'No Data Found');

function site_url($path = '') {
    return SITE_URL . ltrim($path, '/');
}

function base_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

function asset_url($path = '') {
    return SITE_URL . ltrim($path, '/');
}

/**
 * The production database has an optional users activity table. Local copies
 * may only contain signup, so skip activity tracking when that table is absent.
 */
function recordUserActivity($userId, $incrementLoginCount = false) {
    global $dbc;
    static $usersTableExists = null;

    if ($usersTableExists === null) {
        $table = mysqli_query($dbc, "SHOW TABLES LIKE 'users'");
        $usersTableExists = $table && mysqli_num_rows($table) > 0;
    }

    if (!$usersTableExists) {
        return;
    }

    $userId = (int) $userId;
    $loginCount = $incrementLoginCount ? ', login_count = login_count + 1' : '';
    mysqli_query($dbc, "UPDATE users SET last_activity = NOW()$loginCount WHERE id = $userId");
}


/* ---------- AUTO LOGIN USING COOKIE (SECURE) ---------- */

if (!isset($_SESSION['id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    
    // Use prepared statement for secure token verification
    $user = getRow($dbc, "SELECT id, email, username FROM signup WHERE remember_token = ? LIMIT 1", [$token], 's');
    
    if ($user) {
        
        $user_id = $user['id'];

        recordUserActivity($user_id, true);

        $_SESSION['id'] = $user['id'];
        $_SESSION['login'] = 'yes';
        $_SESSION['email'] = $user['email'];
        $_SESSION['username'] = $user['username'];
    }
}

/* ---------- NORMAL SESSION LOGIN (SECURE) ---------- */

if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
    $loginid = $_SESSION['id'];
    
    // Use prepared statement for secure session verification
    $rowlogin = getRow($dbc, "SELECT * FROM signup WHERE id = ? LIMIT 1", [$loginid], 'i');

        recordUserActivity($loginid, true);
}

if (isset($_GET['logout'])) {

    setcookie("remember_token", "", time() - 3600, "/");

    $_SESSION = [];
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit;
}
