<?php
require "config.php";
if (empty($_SESSION["member_id"])) { header("Location: login.php"); exit; }

// only checks the id, never who owns it
$stmt = $pdo->prepare("SELECT id, owner_id, title FROM items WHERE id = ?");
$stmt->execute([$_GET["id"] ?? 0]);
$item = $stmt->fetch();

if (!$item) { http_response_code(404); exit("Not found."); }
?>
<h1>Item #<?= (int) $item["id"] ?></h1>
<p><?= h($item["title"]) ?></p>
<p><small>owner: <?= (int) $item["owner_id"] ?></small></p>
<a href="dashboard.php">Back</a>
