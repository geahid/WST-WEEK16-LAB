
<?php
require_once 'includes/auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $message = 'Please enter valid details. Password must be at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash)
                 VALUES (?, ?, ?)'
            );

            $stmt->execute([$name, $email, $hash]);

            header('Location: login.php');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = 'Registration could not be completed.';
            } else {
                throw $e;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/week16/style.css">
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h1>Create Account</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password"
               placeholder="Password (8 characters minimum)" required>
        <button type="submit">Register</button>
    </form>

    <a href="login.php">Already have an account? Login</a>
</body>
</html>
