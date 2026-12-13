<?php
// Simple password migration script
$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbase = "awedience";

// Connect directly
$dbc = mysqli_connect($host, $dbuser, $dbpass, $dbase, 3306, '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');

if (!$dbc) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($dbc, "utf8");

// Include security functions
require_once(__DIR__ . '/includes/security.php');

echo "🔄 Starting password migration...\n";

$stmt = $dbc->prepare("SELECT id, password FROM signup");
$stmt->execute();
$result = $stmt->get_result();

$migrated = 0;
$skipped = 0;

while ($row = $result->fetch_assoc()) {
    $passwordInfo = password_get_info($row['password']);

    if ($row['password'] === '' || $passwordInfo['algo'] !== 0) {
        $skipped++;
        continue;
    }

    $hashed = hashPassword($row['password']);
    $update = $dbc->prepare("UPDATE signup SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashed, $row['id']);
    $update->execute();
    $migrated++;
    echo "✅ Migrated user ID: {$row['id']}\n";
}

echo "\n🎉 Migration complete!\n";
echo "📊 Migrated: $migrated passwords\n";
echo "⏭️  Skipped: $skipped (already hashed or blank)\n";

$dbc->close();
?>