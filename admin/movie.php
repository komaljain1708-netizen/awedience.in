<?php
// Database connection
$dbc = mysqli_connect("localhost", "bharatso_root", "h3u!j?O{i*keTJ;B", "bharatso_enigma")
    or die("Unable to select database");

// Fetch all movies
$query1 = "SELECT * FROM movie_list ORDER BY id DESC";
$exe = mysqli_query($dbc, $query1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Awedience | View Movies</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>

<body>
<?php include_once('./templates/sidebar.php'); ?>
<br><br>

<div class="container" style="margin-top: 75px;">
    <h2>Movie List</h2>
    <table id="movieTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>TMDB ID</th>
                <th>Movie Name</th>
                <th>Release Date</th>
                <th>Rating</th>
                <th>Overview</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row1 = mysqli_fetch_assoc($exe)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row1['tmdb_id']) ?></td>
                    <td><?= htmlspecialchars($row1['title']) ?></td>
                    <td><?= htmlspecialchars($row1['release_date']) ?></td>
                    <td><?= htmlspecialchars($row1['rating']) ?></td>
                    <td><?= htmlspecialchars($row1['overview']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#movieTable').DataTable({
        "pageLength": 10, // default 10 rows per page
        "lengthMenu": [5, 10, 25, 50, 100],
        "order": [[2, "desc"]] // sort by Release Date (column index 2) descending
    });
});
</script>

<?php include_once('./templates/footer.php'); ?>
</body>
</html>
