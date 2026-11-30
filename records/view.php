<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit('Invalid record ID.');
}

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT id, name, email, year_level
     FROM students
     WHERE id = ? AND user_id = ?
     LIMIT 1'
);

$stmt->execute([$id, $userId]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student Record</title>
</head>
<body>
    <h1>Student Record</h1>

    <p><strong>ID:</strong> <?= (int) $record['id'] ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($record['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($record['email']) ?></p>
    <p><strong>Year Level:</strong> <?= htmlspecialchars((string) $record['year_level']) ?></p>

    <a href="index.php">Back to My Records</a>
</body>
</html>