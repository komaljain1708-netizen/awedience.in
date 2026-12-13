<?php

function syncBlogMovieMentions($dbc, $blog_id, $blog_content)
{
    $blog_id = (int)$blog_id;

    if ($blog_id <= 0) {
        return false;
    }

    // Extract movie IDs from Awedience movie URLs
 
$movie_ids = array();

// NEW URL FORMAT:
// https://awedience.in/movies/movie-name-1330021
preg_match_all(
    '~(?:https?://(?:www\.)?awedience\.in)?/movies/[^/\s"\'<>?#]*?-(\d+)(?=[/?#"\'<>\s]|$)~i',
    $blog_content,
    $new_matches
);

if (!empty($new_matches[1])) {
    $movie_ids = array_merge($movie_ids, $new_matches[1]);
}

// OLD URL FORMAT:
// https://awedience.in/movieDetailPage.php?movie_id=191398
preg_match_all(
    '~movieDetailPage\.php\?[^"\'<>\s#]*?\bmovie_id=(\d+)~i',
    $blog_content,
    $old_matches
);

if (!empty($old_matches[1])) {
    $movie_ids = array_merge($movie_ids, $old_matches[1]);
}

// Remove duplicates and preserve order
$movie_ids = array_values(array_unique($movie_ids));



    mysqli_begin_transaction($dbc);

    try {

        // Remove old movie mentions for this blog
        $stmt = mysqli_prepare(
            $dbc,
            "DELETE FROM blog_movie_mentions WHERE blog_id = ?"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($dbc));
        }

        mysqli_stmt_bind_param($stmt, "i", $blog_id);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);

        // Insert current movie mentions
        $stmt = mysqli_prepare(
            $dbc,
            "INSERT INTO blog_movie_mentions
             (blog_id, movie_id, sort_order)
             VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            throw new Exception(mysqli_error($dbc));
        }

        $sort_order = 1;

        foreach ($movie_ids as $movie_id) {

            $movie_id = (int)$movie_id;

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $blog_id,
                $movie_id,
                $sort_order
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(mysqli_stmt_error($stmt));
            }

            $sort_order++;
        }

        mysqli_stmt_close($stmt);

        mysqli_commit($dbc);

        return true;

    } catch (Exception $e) {

        mysqli_rollback($dbc);

        error_log($e->getMessage());

        return false;
    }
}
?>
