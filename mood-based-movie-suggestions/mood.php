<?php
ob_start();
include_once('../includes/connect.php');


/*
|--------------------------------------------------------------------------
| Fetch active moods
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        mood_id,
        name,
        display_text,
        description,
        color_class
    FROM moods
    WHERE is_active = 1
    ORDER BY mood_id ASC
";

$result = mysqli_query($dbc, $sql);

if (!$result) {
    error_log('Unable to load moods: ' . mysqli_error($dbc));
    die("Unable to load moods.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Choose a Mood | Awedience</title>

  <link rel="stylesheet" href="../src/css/bootstrap.min.css">
  <link rel="stylesheet" href="../src/css/style.css">
  <link rel="stylesheet" href="mood-suggestions.css">
</head>

<body class="mood-suggestions-page">

<main class="suggestion-shell selection-shell">

  <header class="suggestion-header">
    <a href="index.html" class="back-link">
      <span aria-hidden="true">&#8592;</span> Back
    </a>
  </header>

  <p class="selection-prompt">
    Select from the moods below
  </p>

  <div class="mood-grid">

    <?php while ($mood = mysqli_fetch_assoc($result)) { ?>

      <a
        class="mood-card <?php echo htmlspecialchars($mood['color_class']); ?>"
        href="suggestions.php?mood_id=<?php echo (int)$mood['mood_id']; ?>"
      >

        <strong>
          <?php echo nl2br(htmlspecialchars($mood['display_text'])); ?>
        </strong>

        <?php if (!empty($mood['description'])) { ?>
          <small>
            <?php echo nl2br(htmlspecialchars($mood['description'])); ?>
          </small>
        <?php } ?>

      </a>

    <?php } ?>

  </div>

  <nav class="bottom-nav" aria-label="Primary navigation">
    <a class="active" href="index.html">
      <span>⌂</span>Home
    </a>

    <a href="#">
      <span>▤</span>Subtext
    </a>

    <a href="#">
      <span>⌕</span>Search
    </a>

    <a href="#">
      <span>◉</span>Angela
    </a>
  </nav>

</main>

</body>
</html>
