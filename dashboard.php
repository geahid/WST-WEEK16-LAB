<?php
require "config.php";

if (empty($_SESSION["member_id"])) {
    header("Location: login.php");
    exit;
}
// stops the back button from showing this page after logout
header("Cache-Control: no-store");

$me = $_SESSION["member_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && trim($_POST["title"] ?? "") !== "") {
    $stmt = $pdo->prepare("INSERT INTO items (owner_id, title) VALUES (?, ?)");
    $stmt->execute([$me, trim($_POST["title"])]);
}

$stmt = $pdo->prepare("SELECT id, title FROM items WHERE owner_id = ? ORDER BY id");
$stmt->execute([$me]);
?>
<h1>Dashboard (member <?= (int) $me ?>)</h1>
<form method="post">
  <input name="title" placeholder="New item">
  <button>Add</button>
</form>
<ul>
  <?php foreach ($stmt as $row): ?>
    <li>#<?= (int) $row["id"] ?> <?= h($row["title"]) ?>
      - <a href="view-vulnerable.php?id=<?= (int) $row["id"] ?>">view</a>
      - <a href="view-fixed.php?id=<?= (int) $row["id"] ?>">view (fixed)</a>
    </li>
  <?php endforeach; ?>
</ul>
<p><a href="logout.php">Log out</a></p>
<p><small>lab only, session id: <?= h(session_id()) ?></small></p>
