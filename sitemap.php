<?php
ob_start();
/**
 * Dynamic XML sitemap.
 *
 * Public URLs are emitted on every request. Published Subtext articles are
 * read from the database, so newly published articles appear automatically.
 */
include_once __DIR__ . '/includes/connect.php';

$baseUrl = rtrim(defined('SITE_URL') ? SITE_URL : 'https://awedience.in', '/');
$urls = [];

function addSitemapUrl(array &$urls, string $baseUrl, string $path, ?string $lastModified = null, string $changeFrequency = 'weekly', string $priority = '0.7'): void
{
    $urls[$path] = [
        'loc' => $baseUrl . $path,
        'lastmod' => safeLastmod($lastModified),
       // 'lastmod' => $lastModified ? date('Y-m-d', strtotime($lastModified)) : null,
        'changefreq' => $changeFrequency,
        'priority' => $priority,
    ];
}

function safeLastmod($date, $fallback = null)
{
    $candidates = [$date, $fallback];

    foreach ($candidates as $d) {
        if (empty($d) || strpos($d, '0000-00-00') === 0) {
            continue; // skip NULL, empty, and MySQL zero dates
        }
        $ts = strtotime($d);
        if ($ts === false || $ts < strtotime('2000-01-01')) {
            continue; // unparseable or unrealistically old
        }
        if ($ts > time()) {
            $ts = time(); // never allow a future date
        }
        return date('Y-m-d', $ts);
    }
    return null; // no valid date: omit lastmod
}

function sitemapSlug(string $value, string $fallback): string
{
    $slug = strtolower(trim($value));
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim((string) $slug, '-');

    return $slug !== '' ? $slug : $fallback;
}

// Public, indexable pages only. Account, search, action, and admin pages are
// intentionally excluded because they are user-specific or not crawl targets.
$staticPages = [
    ['/', null, 'daily', '1.0'],
    ['/movies.php', null, 'daily', '0.9'],
    ['/series.php', null, 'daily', '0.9'],
    ['/subtext/', null, 'daily', '0.9'],
    ['/subtext/authors.php', null, 'weekly', '0.7'],
    ['/signup.php', null, 'monthly', '0.4'],
    ['/terms.php', null, 'yearly', '0.3'],
];

foreach ($staticPages as [$path, $lastModified, $changeFrequency, $priority]) {
    addSitemapUrl($urls, $baseUrl, $path, $lastModified, $changeFrequency, $priority);
}

// Add all published articles using the canonical route defined in .htaccess.
$blogTable = mysqli_query($dbc, "SHOW TABLES LIKE 'blog'");
if ($blogTable && mysqli_num_rows($blogTable) > 0) {
    $query = mysqli_query(
        $dbc,
        "SELECT id, short_title, blog_date, created_date, updated_date
         FROM blog
         WHERE status = 1
         ORDER BY COALESCE(updated_date, created_date, blog_date) DESC, id DESC"
    );

    if ($query) {
        while ($blog = mysqli_fetch_assoc($query)) {
            $id = (int) $blog['id'];
            if ($id < 1) {
                continue;
            }

            $slug = sitemapSlug((string) $blog['short_title'], 'article');
            $lastModified = $blog['updated_date'] ?: ($blog['created_date'] ?: $blog['blog_date']);
            addSitemapUrl(
                $urls,
                $baseUrl,
                '/subtext/' . rawurlencode($slug) . '-' . $id,
                $lastModified,
                'weekly',
                '0.8'
            );
        }
    }
}

// Add all movies from movie_list
$movieTable = mysqli_query($dbc, "SHOW TABLES LIKE 'movie_list'");

if ($movieTable && mysqli_num_rows($movieTable) > 0) {

    $movieQuery = mysqli_query(
        $dbc,
        "SELECT tmdb_id, title, release_date
         FROM movie_list
         WHERE tmdb_id > 0
           AND title IS NOT NULL
           AND title != ''
         ORDER BY release_date DESC"
    );

    if ($movieQuery) {

        while ($movie = mysqli_fetch_assoc($movieQuery)) {

            $movieId = (int) $movie['tmdb_id'];

            if ($movieId < 1) {
                continue;
            }

            $movieTitle = trim((string) $movie['title']);

            if ($movieTitle === '') {
                continue;
            }

            // Generate the same SEO slug used by movie_url()
            $slug = sitemapSlug($movieTitle, 'movie');

            $lastModified = !empty($movie['release_date'])
                ? $movie['release_date']
                : null;

            addSitemapUrl(
                $urls,
                $baseUrl,
                '/movies/' . rawurlencode($slug) . '-' . $movieId,
                $lastModified,
                'monthly',
                '0.7'
            );
        }
    }
}

ob_end_clean();
header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: index, follow');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($urls as $url) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($url['lastmod']) {
        echo '    <lastmod>' . htmlspecialchars($url['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    }
    echo '    <changefreq>' . $url['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $url['priority'] . "</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>' . "\n";
