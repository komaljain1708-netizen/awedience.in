
<?php
include('includes/connect.php');

// if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
//     header("Location: index.php");
//     exit;
// }

require_once __DIR__ . '/../../api/tmdb_api.php';

// India country
$countryQuery = mysqli_query($dbc, "
    SELECT id FROM countries
    WHERE country_code = 'IN'
    LIMIT 1
");

if (!$countryQuery || mysqli_num_rows($countryQuery) == 0) {
    die("India country record not found.");
}

$country = mysqli_fetch_assoc($countryQuery);
$countryId = (int)$country['id'];


// Active / Inactive and Featured / Unfeatured update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_ott'])) {

    $ottId = (int)($_POST['ott_id'] ?? 0);
    $field = $_POST['field'] ?? '';
    $value = (int)($_POST['value'] ?? 0);

    // Only these two fields can be updated
    $allowedFields = ['is_active', 'is_featured'];

    if ($ottId > 0 && in_array($field, $allowedFields, true) && in_array($value, [0, 1], true)) {

        $sql = "UPDATE ott_providers
                SET $field = ?
                WHERE id = ? AND country_id = ?";

        $stmt = mysqli_prepare($dbc, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iii", $value, $ottId, $countryId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header("Location: ott-providers.php");
    exit;
}


// Fetch movie providers from TMDB
// $url = "https://api.themoviedb.org/3/watch/providers/movie"
//      . "?watch_region=IN&language=en-US"
//      . "&api_key=" . urlencode(TMDB_API_KEY);

// $tmdbData = tmdbRequest($url);
// $providers = $tmdbData['results'] ?? [];



$apiUrl = "https://api.themoviedb.org/3/watch/providers/";

$movieData = tmdbRequest(
    $apiUrl . "movie?watch_region=IN&language=en-US&api_key=" . urlencode(TMDB_API_KEY)
);

$tvData = tmdbRequest(
    $apiUrl . "tv?watch_region=IN&language=en-US&api_key=" . urlencode(TMDB_API_KEY)
);

// Movie aur TV providers ko combine karein
$providerList = [];

foreach ([$movieData, $tvData] as $data) {
    foreach (($data['results'] ?? []) as $provider) {
        $id = (int)$provider['provider_id'];
        $providerList[$id] = $provider;
    }
}

$providers = array_values($providerList);

$syncMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sync_providers'])) {

    $stmt = mysqli_prepare($dbc, "
        INSERT INTO ott_providers
        (
            country_id,
            tmdb_provider_id,
            provider_name,
            provider_slug,
            logo_path,
            display_priority,
            is_featured,
            is_active
        )
        VALUES (?, ?, ?, ?, ?, ?, 0, 1)
        ON DUPLICATE KEY UPDATE
            tmdb_provider_id = VALUES(tmdb_provider_id),
            provider_name = VALUES(provider_name),
            logo_path = VALUES(logo_path),
            display_priority = VALUES(display_priority)
    ");

    if (!$stmt) {
        $syncMessage = "Database query error: " . mysqli_error($dbc);
    } else {
        $syncedCount = 0;

        foreach ($providers as $provider) {

            $providerId = (int)$provider['provider_id'];
            $providerName = $provider['provider_name'];

            $providerSlug = strtolower(
                trim(
                    preg_replace('/[^a-z0-9]+/i', '-', $providerName),
                    '-'
                )
            );

            $logoPath = $provider['logo_path'] ?? '';
            $priority = (int)($provider['display_priority'] ?? 0);

            mysqli_stmt_bind_param(
                $stmt,
                "iisssi",
                $countryId,
                $providerId,
                $providerName,
                $providerSlug,
                $logoPath,
                $priority
            );

            if (mysqli_stmt_execute($stmt)) {
                $syncedCount++;
            }
        }

        mysqli_stmt_close($stmt);

        $syncMessage = "Successfully synced $syncedCount OTT providers.";
    }
}



// Fetch saved OTT providers from database
$dbQuery = mysqli_query($dbc, "
    SELECT *
    FROM ott_providers
    WHERE country_id = $countryId
    ORDER BY display_priority ASC, provider_name ASC
");

$ottProviders = [];

if ($dbQuery) {
    while ($row = mysqli_fetch_assoc($dbQuery)) {
        $ottProviders[] = $row;
    }
}


if ($dbQuery) {
    while ($row = mysqli_fetch_assoc($dbQuery)) {
        if ($row['tmdb_provider_id'] !== null) {
            $existingProviders[(int)$row['tmdb_provider_id']] = true;
        }
    }
}

include('partials/html.php');
?>

<head>
    <?php $title = "OTT Management"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
<div class="wrapper">

    <?php $title = "OTT Management"; include('partials/menu.php'); ?>

    <div class="page-content">
        <div class="page-container">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <!--<div class="card-header d-flex justify-content-between align-items-center">-->
                            <!--    <h4 class="card-title">OTT Management</h4>-->
                            <!--    <span class="badge bg-primary">-->
                            <!--        India (IN)-->
                            <!--    </span>-->
                            <!--</div>-->
                            
                            
<div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title">OTT Management</h4>

    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary">India (IN)</span>

        <form method="POST">
            <button type="submit" name="sync_providers"
                    value="1" class="btn btn-primary btn-sm">
                <i class="ti ti-refresh"></i> Sync OTT Providers
            </button>
        </form>
    </div>
</div>


                            <div class="card-body">

                                <?php if (!empty($syncMessage)) { ?>
                                    <div class="alert alert-success">
                                        <?php echo htmlspecialchars($syncMessage); ?>
                                    </div>
                                <?php } ?>
                                
                       
                                <div class="row mb-3">
                                
                                    <div class="col-md-4">
                                        <div class="alert alert-info mb-0">
                                            Total Providers:
                                            <strong><?php echo count($ottProviders); ?></strong>
                                        </div>
                                    </div>
                                
                                    <div class="col-md-4">
                                        <div class="alert alert-success mb-0">
                                            Active Providers:
                                            <strong>
                                                <?php
                                                echo count(array_filter($ottProviders, function($p) {
                                                    return (int)$p['is_active'] === 1;
                                                }));
                                                ?>
                                            </strong>
                                        </div>
                                    </div>
                                
                                    <div class="col-md-4">
                                        <div class="alert alert-warning mb-0">
                                            Featured Providers:
                                            <strong>
                                                <?php
                                                echo count(array_filter($ottProviders, function($p) {
                                                    return (int)$p['is_featured'] === 1;
                                                }));
                                                ?>
                                            </strong>
                                        </div>
                                    </div>
                                
                                </div>


                     
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">
                                
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Logo</th>
                                                <th>OTT Provider</th>
                                                <th>TMDB ID</th>
                                                <th>Active</th>
                                                <th>Featured</th>
                                                <!--<th>Action</th>-->
                                            </tr>
                                        </thead>
                                
                                        <tbody>
                                
                                        <?php if (!empty($ottProviders)) {
                                            foreach ($ottProviders as $ott) {
                                                $logo = $ott['logo_path'];
                                        ?>
                                
                                            <tr>
                                                <td><?php echo (int)$ott['id']; ?></td>
                                
                                                <td>
                                                    <?php if (!empty($logo)) { ?>
                                                        <img
                                                            src="https://image.tmdb.org/t/p/w92<?php echo htmlspecialchars($logo); ?>"
                                                            alt="OTT Logo"
                                                            style="max-width:70px; max-height:45px; object-fit:contain;"
                                                        >
                                                    <?php } else { ?>
                                                        -
                                                    <?php } ?>
                                                </td>
                                
                                                <td>
                                                    <strong>
                                                        <?php echo htmlspecialchars($ott['provider_name']); ?>
                                                    </strong>
                                                </td>
                                
                                                <td><?php echo (int)$ott['tmdb_provider_id']; ?></td>
                                
                                                <td>
                                                    <form method="POST">
                                                        <input type="hidden" name="ott_id"
                                                               value="<?php echo (int)$ott['id']; ?>">
                                
                                                        <input type="hidden" name="field" value="is_active">
                                
                                                        <input type="hidden" name="value"
                                                               value="<?php echo (int)!$ott['is_active']; ?>">
                                
                                                        <button type="submit" name="update_ott" value="1"
                                                                class="btn btn-sm <?php echo $ott['is_active'] ? 'btn-success' : 'btn-secondary'; ?>">
                                                            <?php echo $ott['is_active'] ? 'Active' : 'Inactive'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                
                                                <td>
                                                    <form method="POST">
                                                        <input type="hidden" name="ott_id"
                                                               value="<?php echo (int)$ott['id']; ?>">
                                
                                                        <input type="hidden" name="field" value="is_featured">
                                
                                                        <input type="hidden" name="value"
                                                               value="<?php echo (int)!$ott['is_featured']; ?>">
                                
                                                        <button type="submit" name="update_ott" value="1"
                                                                class="btn btn-sm <?php echo $ott['is_featured'] ? 'btn-primary' : 'btn-outline-secondary'; ?>">
                                                            <?php echo $ott['is_featured'] ? 'Featured' : 'Not Featured'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                
                                                <!--<td>-->
                                                <!--    <span class="badge bg-light text-dark">-->
                                                <!--        <?php echo htmlspecialchars($ott['provider_slug']); ?>-->
                                                <!--    </span>-->
                                                <!--</td>-->
                                            </tr>
                                
                                        <?php
                                            }
                                        } else { ?>
                                
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    No OTT providers found.
                                                </td>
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

        <?php include('partials/footer.php'); ?>
    </div>
</div>

<?php include('partials/customizer.php'); ?>
<?php include('partials/footer-scripts.php'); ?>

</body>
</html>
