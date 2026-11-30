
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT id, name, email
     FROM students
     WHERE user_id = ?
     ORDER BY id ASC"
);

$stmt->execute([$userId]);
$records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/week16/style.css">
    <meta charset="UTF-8">
    <title>My Records</title>
</head>
<body>

    <h1>My Student Records</h1>

    <p>Logged in User ID: <?= $userId ?></p>

    <?php if (empty($records)): ?>

        <p>No records assigned to your account.</p>

    <?php else: ?>

        <?php foreach ($records as $record): ?>

            <div>
                <h3><?= htmlspecialchars($record['name']) ?></h3>

                <p><?= htmlspecialchars($record['email']) ?></p>

                <a href="view.php?id=<?= (int)$record['id'] ?>">
                    View Record
                </a>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="../dashboard.php">Back to Dashboard</a>

</body>
</html>
