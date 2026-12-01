
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

// Verify the CSRF token before processing the action.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('403 Forbidden: Invalid CSRF token.');
    }
}

// Generate a token for the user's session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        exit('Invalid email address.');
    }

    try {
        $stmt = $pdo->prepare(
            'UPDATE users SET email = ? WHERE id = ?'
        );

        $stmt->execute([
            $email,
            $_SESSION['user_id']
        ]);

        $message = 'Email updated successfully.';
    } catch (PDOException $e) {
        $message = 'Unable to update email. It may already be in use.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Email</title>
    <link rel="stylesheet" href="/week16/style.css">
</head>
<body>
    <div class="container">
        <h1>Change Account Email</h1>

        <?php if ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="change-email.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label for="email">New email address</label>
            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <button type="submit">Update Email</button>
        </form>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
