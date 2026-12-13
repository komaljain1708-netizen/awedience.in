<?php
// CLI script for password migration
include 'includes/connect.php';
// security.php is already included by connect.php

$stmt = $dbc->prepare("SELECT id, password FROM signup");
$stmt->execute();
$result = $stmt->get_result();

$migrated = 0;
while ($row = $result->fetch_assoc()) {
    $passwordInfo = password_get_info($row['password']);

    // Only migrate passwords that are not already stored as PHP password hashes
    if ($row['password'] === '' || $passwordInfo['algo'] !== 0) {
        continue;
    }

    $hashed = hashPassword($row['password']);
    $update = $dbc->prepare("UPDATE signup SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashed, $row['id']);
    $update->execute();
    $migrated++;
}

echo "✅ Migration complete! $migrated passwords migrated to bcrypt.\n";
?>