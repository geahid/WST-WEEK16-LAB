<?php
require "config.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $pass = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT id, password_hash, fails FROM members WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // slow down after 3 wrong tries on the same account
    if ($user && $user["fails"] >= 3) {
        sleep(min(5, $user["fails"] - 2));
    }

    // unknown email still does a verify so the timing looks the same
    $hash = $user ? $user["password_hash"] : password_hash("not-a-real-password", PASSWORD_DEFAULT);
    $ok = password_verify($pass, $hash) && $user;

    if ($ok) {
        $pdo->prepare("UPDATE members SET fails = 0 WHERE id = ?")->execute([$user["id"]]);
        session_regenerate_id(true);
        $_SESSION["member_id"] = $user["id"];
        header("Location: dashboard.php");
        exit;
    }

    if ($user) {
        $pdo->prepare("UPDATE members SET fails = fails + 1 WHERE id = ?")->execute([$user["id"]]);
    }
    $msg = "Wrong email or password.";
}
?>
<h1>Log in</h1>
<p><?= h($msg) ?></p>
<form method="post">
  <input name="email" placeholder="Email">
  <input name="password" type="password" placeholder="Password">
  <button>Log in</button>
</form>
<a href="register.php">Register</a>
<p><small>lab only, session id: <?= h(session_id()) ?></small></p>
