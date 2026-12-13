<?php
/**
 * Blog Configuration File
 * Database connection for blog functionality
 */

// Database Configuration
$host = "localhost";
$dbuser = "bharatso_root"; // Change this to your MySQL username
$dbpass = "h3u!j?O{i*keTJ;B"; // Change this to your MySQL password (empty for XAMPP default)
$dbase = "bharatso_awedience"; // Ensure this database exists

// Connect to database with socket path for XAMPP

// $dbc = mysqli_connect($host, $dbuser, $dbpass, $dbase);
// Create connection
$conn = mysqli_connect($host, $dbuser, $dbpass, $dbase);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set
mysqli_set_charset($conn, "utf8");

// Get base URL for images and resources
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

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

/**
 * Return the canonical public URL for a Subtext article.
 */
function blog_url(array $blog) {
    $id = (int)($blog['id'] ?? 0);
    $slug = trim((string)($blog['slug'] ?? ''));

    if ($slug === '') {
        $slug = strtolower(trim((string)($blog['short_title'] ?? 'article')));
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        $slug = trim($slug, '-');
    }

    $base = rtrim(BASE_URL, '/');
    return $base . '/subtext/' . rawurlencode($slug ?: 'article') . '-' . $id;
}

// Use the connection globally
$dbc = $conn;

// Include security helper functions
require_once(__DIR__ . '/../includes/security.php');

// Blog action function for likes and saves
function blog_action($blog_id, $user_id, $action, $type = 'blog') {
    global $conn;
    
    if (!$user_id || !$blog_id) {
        return false;
    }
    
    $table = ($action === 'like') ? 'blog_likes' : 'blog_saves';
    $date_field = ($action === 'like') ? 'liked_date' : 'saved_date';
    
    // Check if already exists
    $check_query = "SELECT id FROM $table WHERE blog_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Remove (unlike or unsave)
        $delete_query = "DELETE FROM $table WHERE blog_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user_id);
        mysqli_stmt_execute($stmt);
        return 'removed';
    } else {
        // Add (like or save)
        $insert_query = "INSERT INTO $table (blog_id, user_id, $date_field) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user_id);
        mysqli_stmt_execute($stmt);
        return 'added';
    }
}

function ensure_author_favorites_table() {
    global $conn;
    $sql = "CREATE TABLE IF NOT EXISTS blog_author_favorites (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        author_id INT(11) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_user_author (user_id, author_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
    mysqli_query($conn, $sql);
}

ensure_author_favorites_table();

function toggle_author_favorite($user_id, $author_id) {
    global $conn;
    if (!$user_id || !$author_id) {
        return false;
    }

    $check_query = "SELECT id FROM blog_author_favorites WHERE user_id = ? AND author_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $author_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $delete_query = "DELETE FROM blog_author_favorites WHERE user_id = ? AND author_id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, 'ii', $user_id, $author_id);
        mysqli_stmt_execute($stmt);
        return 'removed';
    }

    $insert_query = "INSERT INTO blog_author_favorites (user_id, author_id, created_at) VALUES (?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $author_id);
    mysqli_stmt_execute($stmt);
    return 'added';
}

function author_is_favorite($user_id, $author_id) {
    global $conn;
    if (!$user_id || !$author_id) {
        return false;
    }

    $check_query = "SELECT id FROM blog_author_favorites WHERE user_id = ? AND author_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $author_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

function get_user_favorite_authors($user_id) {
    global $conn;
    if (!$user_id) {
        return [];
    }

    $query = "SELECT a.id, a.display_name, a.profile_img FROM blog_author a 
        JOIN blog_author_favorites f ON f.author_id = a.id 
        WHERE f.user_id = ? 
        ORDER BY f.created_at DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

function isFullPath($image) {
    return preg_match('/^(https?:\/\/|\/)/i', $image);
}
?>
