
<?php
require_once 'includes/auth.php';
require_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/week16/style.css">
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>

    <p>You are successfully logged in.</p>

    <p>User ID: <?= (int)$_SESSION['user_id'] ?></p>

    <p>Session ID: <?= htmlspecialchars(session_id()) ?></p>

    <a href="records/index.php">My Records</a>

    <form action="logout.php" method="POST">
        <button type="submit">Logout</button>
    </form>
</body>
</html>
