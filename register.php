<?php
require "config.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $msg = "Use a real email and a password of 8+ characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO members (email, password_hash) VALUES (?, ?)");
            $stmt->execute([$email, password_hash($pass, PASSWORD_DEFAULT)]);
            $msg = "Account created. You can log in.";
        } catch (PDOException $e) {
            $msg = "Could not create that account.";
        }
    }
}
?>
<h1>Register</h1>
<p><?= h($msg) ?></p>
<form method="post">
  <input name="email" placeholder="Email">
  <input name="password" type="password" placeholder="Password">
  <button>Register</button>
</form>
<a href="login.php">Log in</a>
