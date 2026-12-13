<?php
/**
 * Blog API Endpoints
 * Handles: Like, Save, Share, View Count operations
 */

session_start();
header('Content-Type: application/json; charset=UTF-8');

require_once(__DIR__ . '/../includes/connect.php');

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => ''];

// Check if user is logged in
$user_id = $_SESSION['id'] ?? null;

switch ($action) {
    
    /**
     * Toggle Like on a blog
     * POST: blog_id, action (like/unlike)
     */
    case 'toggle_like':
        if (!$user_id) {
            $response['message'] = 'Please login to like blogs';
            http_response_code(401);
            break;
        }
        
        $blog_id = isset($_POST['blog_id']) ? (int)$_POST['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        // Check if already liked
        $check = getRow($dbc, "SELECT id FROM blog_likes WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
        
        if ($check) {
            // Unlike
            $result = executeQuery($dbc, "DELETE FROM blog_likes WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
            $response['success'] = $result;
            $response['liked'] = false;
            $response['message'] = 'Blog unliked';
        } else {
            // Like
            $result = executeQuery($dbc, "INSERT INTO blog_likes (blog_id, user_id) VALUES (?, ?)", [$blog_id, $user_id], 'ii');
            $response['success'] = $result;
            $response['liked'] = true;
            $response['message'] = 'Blog liked';
        }
        
        // Get total likes
        if ($response['success']) {
            $likes = getRow($dbc, "SELECT COUNT(*) as count FROM blog_likes WHERE blog_id = ?", [$blog_id], 'i');
            $response['like_count'] = $likes['count'] ?? 0;
        }
        
        break;
    
    /**
     * Get like status and count
     * GET: blog_id
     */
    case 'get_like_status':
        $blog_id = isset($_GET['blog_id']) ? (int)$_GET['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        // Get total likes
        $likes = getRow($dbc, "SELECT COUNT(*) as count FROM blog_likes WHERE blog_id = ?", [$blog_id], 'i');
        $response['like_count'] = $likes['count'] ?? 0;
        
        // Check if user liked
        $response['is_liked'] = false;
        if ($user_id) {
            $check = getRow($dbc, "SELECT id FROM blog_likes WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
            $response['is_liked'] = !empty($check);
        }
        
        $response['success'] = true;
        break;
    
    /**
     * Toggle Save (bookmark) a blog
     * POST: blog_id, action (save/unsave)
     */
    case 'toggle_save':
        if (!$user_id) {
            $response['message'] = 'Please login to save blogs';
            http_response_code(401);
            break;
        }
        
        $blog_id = isset($_POST['blog_id']) ? (int)$_POST['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        // Check if already saved
        $check = getRow($dbc, "SELECT id FROM blog_saves WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
        
        if ($check) {
            // Unsave
            $result = executeQuery($dbc, "DELETE FROM blog_saves WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
            $response['success'] = $result;
            $response['saved'] = false;
            $response['message'] = 'Blog removed from saved';
        } else {
            // Save
            $result = executeQuery($dbc, "INSERT INTO blog_saves (blog_id, user_id) VALUES (?, ?)", [$blog_id, $user_id], 'ii');
            $response['success'] = $result;
            $response['saved'] = true;
            $response['message'] = 'Blog saved';
        }
        
        break;
    
    /**
     * Get save status
     * GET: blog_id
     */
    case 'get_save_status':
        $blog_id = isset($_GET['blog_id']) ? (int)$_GET['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        $response['is_saved'] = false;
        if ($user_id) {
            $check = getRow($dbc, "SELECT id FROM blog_saves WHERE blog_id = ? AND user_id = ?", [$blog_id, $user_id], 'ii');
            $response['is_saved'] = !empty($check);
        }
        
        $response['success'] = true;
        break;
    
    /**
     * Get all saved blogs for user
     * GET: (no params, uses user_id from session)
     */
    case 'get_saved_blogs':
        if (!$user_id) {
            $response['message'] = 'Please login to view saved blogs';
            http_response_code(401);
            break;
        }
        
        $saved = executeQuery($dbc, 
            "SELECT b.*, ba.display_name as author_name FROM blog_saves bs 
             JOIN blog b ON bs.blog_id = b.id 
             JOIN blog_author ba ON b.blog_author_id = ba.id 
             WHERE bs.user_id = ? AND b.status = 1 
             ORDER BY bs.saved_date DESC", 
            [$user_id], 'i'
        );
        
        $response['success'] = true;
        $response['blogs'] = [];
        
        if ($saved) {
            while ($blog = mysqli_fetch_assoc($saved)) {
                $response['blogs'][] = $blog;
            }
        }
        break;
    
    /**
     * Increment view count
     * POST: blog_id
     */
    case 'increment_views':
        $blog_id = isset($_POST['blog_id']) ? (int)$_POST['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        $result = executeQuery($dbc, "UPDATE blog SET views = views + 1 WHERE id = ?", [$blog_id], 'i');
        
        if ($result) {
            $views = getRow($dbc, "SELECT views FROM blog WHERE id = ?", [$blog_id], 'i');
            $response['success'] = true;
            $response['views'] = $views['views'] ?? 0;
        }
        break;
    
    /**
     * Get blog statistics
     * GET: blog_id
     */
    case 'get_stats':
        $blog_id = isset($_GET['blog_id']) ? (int)$_GET['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        // Get blog with stats
        $blog = getRow($dbc, 
            "SELECT b.views, COUNT(DISTINCT bl.id) as likes FROM blog b 
             LEFT JOIN blog_likes bl ON b.id = bl.blog_id 
             WHERE b.id = ? GROUP BY b.id", 
            [$blog_id], 'i'
        );
        
        if ($blog) {
            $response['success'] = true;
            $response['views'] = $blog['views'] ?? 0;
            $response['likes'] = $blog['likes'] ?? 0;
        }
        break;
    
    /**
     * Share blog (generate share link)
     * GET: blog_id
     */
    case 'share':
        $blog_id = isset($_GET['blog_id']) ? (int)$_GET['blog_id'] : 0;
        
        if (!$blog_id) {
            $response['message'] = 'Invalid blog ID';
            http_response_code(400);
            break;
        }
        
        // $share_url = SITE_URL . 'blog/blog_details.php?id=' . $blog_id;
          $blog = getRow($dbc, "SELECT id, slug, short_title FROM blog WHERE id = ? AND status = 1", [$blog_id], 'i');
        if (!$blog) {
            $response['message'] = 'Blog not found';
            http_response_code(404);
            break;
        }

        $slug = trim((string)($blog['slug'] ?? ''));
        if ($slug === '') {
            $slug = strtolower(trim((string)$blog['short_title']));
            $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
            $slug = trim($slug, '-');
        }
        $share_url = SITE_URL . 'subtext/' . rawurlencode($slug ?: 'article') . '-' . (int)$blog['id'];
        
        $response['success'] = true;
        $response['share_url'] = $share_url;
        $response['share_text'] = 'Check out this blog on Awedience!';
        break;
    
    /**
     * Get trending blogs
     * GET: limit (optional, default 5)
     */
    case 'get_trending':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        
        $trending = executeQuery($dbc, 
            "SELECT b.id, b.short_title, b.blog_image, COUNT(DISTINCT bl.id) as likes 
             FROM blog b 
             LEFT JOIN blog_likes bl ON b.id = bl.blog_id 
             WHERE b.status = 1 
             GROUP BY b.id 
             ORDER BY likes DESC, b.blog_date DESC 
             LIMIT ?", 
            [$limit], 'i'
        );
        
        $response['success'] = true;
        $response['blogs'] = [];
        
        if ($trending) {
            while ($blog = mysqli_fetch_assoc($trending)) {
                $response['blogs'][] = $blog;
            }
        }
        break;
    
    default:
        $response['message'] = 'Invalid action';
        http_response_code(400);
}

echo json_encode($response);
?>
