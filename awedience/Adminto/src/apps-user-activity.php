<?php
include('includes/connect.php');

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
if(!$user_id){
    header('Location: apps-user-contacts.php');
    exit;
}

$user_q = mysqli_query($dbc, "SELECT * FROM signup WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($user_q);
if(!$user){
    header('Location: apps-user-contacts.php');
    exit;
}

function countFavorites($dbc, $user_id, $field, $value){
    $sql = "SELECT COUNT(*) AS total FROM user_favorites WHERE user_id = '$user_id' AND $field = '$value'";
    $result = mysqli_query($dbc, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

$movieCount = countFavorites($dbc, $user_id, 'type', 'movie');
$seriesCount = countFavorites($dbc, $user_id, 'type', 'series');
$actorCount = countFavorites($dbc, $user_id, 'type', 'actor');
$watchlistCount = countFavorites($dbc, $user_id, 'action', 'watchlist');
$watchingNowCount = countFavorites($dbc, $user_id, 'action', 'watchingnow');
$recommendCount = countFavorites($dbc, $user_id, 'action', 'recommend');

$blogLikes = mysqli_fetch_assoc(mysqli_query($dbc, "SELECT COUNT(*) AS total FROM blog_likes WHERE user_id = '$user_id'"))['total'] ?? 0;
$blogSaves = mysqli_fetch_assoc(mysqli_query($dbc, "SELECT COUNT(*) AS total FROM blog_saves WHERE user_id = '$user_id'"))['total'] ?? 0;
$authorFavs = mysqli_fetch_assoc(mysqli_query($dbc, "SELECT COUNT(*) AS total FROM blog_author_favorites WHERE user_id = '$user_id'"))['total'] ?? 0;

$recent_favorites = mysqli_query($dbc, "SELECT * FROM user_favorites WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 20");

include('partials/html.php');
?>

<head>
    <?php $title = "User Activity"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php $title = "User Activity"; include('partials/menu.php'); ?>

        <div class="page-content">
            <div class="page-container">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="card-title mb-0">User Activity</h4>
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)</p>
                                    </div>
                                    <div>
                                        <a href="apps-user-contacts.php" class="btn btn-outline-secondary btn-sm">Back to Users</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-md-4">
                                            <div class="card bg-primary bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-primary">
                                                    <h5 class="mb-2">Total Movies</h5>
                                                    <p class="display-6 mb-0"><?php echo $movieCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-success bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-success">
                                                    <h5 class="mb-2">Total Series</h5>
                                                    <p class="display-6 mb-0"><?php echo $seriesCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-warning bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-warning">
                                                    <h5 class="mb-2">Total Actors</h5>
                                                    <p class="display-6 mb-0"><?php echo $actorCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-info bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-info">
                                                    <h5 class="mb-2">Watchlist</h5>
                                                    <p class="display-6 mb-0"><?php echo $watchlistCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-danger bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-danger">
                                                    <h5 class="mb-2">Watching Now</h5>
                                                    <p class="display-6 mb-0"><?php echo $watchingNowCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-secondary bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-secondary">
                                                    <h5 class="mb-2">Recommended</h5>
                                                    <p class="display-6 mb-0"><?php echo $recommendCount; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-info bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-info">
                                                    <h5 class="mb-2">Blog Likes</h5>
                                                    <p class="display-6 mb-0"><?php echo $blogLikes; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-success bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-success">
                                                    <h5 class="mb-2">Blog Saves</h5>
                                                    <p class="display-6 mb-0"><?php echo $blogSaves; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-warning bg-opacity-10 border-0 h-100 shadow-sm">
                                                <div class="card-body text-center text-warning">
                                                    <h5 class="mb-2">Author Favorites</h5>
                                                    <p class="display-6 mb-0"><?php echo $authorFavs; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <h5>Recent Favorites</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Type</th>
                                                        <th>Action</th>
                                                        <th>TMDB / Item ID</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(mysqli_num_rows($recent_favorites) > 0){ $i = 1; while($fav = mysqli_fetch_assoc($recent_favorites)){ ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo htmlspecialchars($fav['type']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['action']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['tmdb_id']); ?></td>
                                                        <td><?php echo date('d-m-Y H:i', strtotime($fav['created_at'] ?? $fav['create_date'] ?? $fav['created_date'] ?? '')); ?></td>
                                                    </tr>
                                                    <?php } } else { ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No recent favorite activity.</td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('partials/footer.php'); ?>
        </div>
    </div>
    <?php include('partials/customizer.php'); ?>
    <?php include('partials/footer-scripts.php'); ?>
</body>
</html>
