
<?php
require_once 'includes/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, name, email, password_hash,
                failed_attempts, locked_until
         FROM users WHERE email = ?'
    );
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $valid = false;

    if ($user && $password !== '') {
        $locked = $user['locked_until'] !== null &&
                  strtotime($user['locked_until']) > time();

        if (!$locked) {
            $valid = password_verify(
                $password,
                $user['password_hash']
            );
        }
    }

    if ($user && $valid) {
        // Immediately regenerate the session after password verification.
        session_regenerate_id(true);

        $pdo->prepare(
            'UPDATE users
             SET failed_attempts = 0, locked_until = NULL
             WHERE id = ?'
        )->execute([$user['id']]);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header('Location: dashboard.php');
        exit;
    }

    if ($user) {
        $attempts = (int)$user['failed_attempts'] + 1;

        if ($attempts >= 3) {
            $pdo->prepare(
                'UPDATE users
                 SET failed_attempts = 0,
                     locked_until = DATE_ADD(NOW(), INTERVAL 30 SECOND)
                 WHERE id = ?'
            )->execute([$user['id']]);

            sleep(2);
        } else {
            $pdo->prepare(
                'UPDATE users SET failed_attempts = ?
                 WHERE id = ?'
            )->execute([$attempts, $user['id']]);
        }
    }

    // Same response for unknown email and incorrect password.
    $message = 'Invalid email or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/week16/style.css">
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="email" name="email"
               placeholder="Email" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <a href="register.php">Create an account</a>
</body>
</html>
