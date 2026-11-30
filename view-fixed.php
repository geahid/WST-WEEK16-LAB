<?php
require "config.php";
if (empty($_SESSION["member_id"])) { header("Location: login.php"); exit; }

// owner is part of the query now
$stmt = $pdo->prepare("SELECT id, title FROM items WHERE id = ? AND owner_id = ?");
$stmt->execute([$_GET["id"] ?? 0, $_SESSION["member_id"]]);
$item = $stmt->fetch();

if (!$item) { http_response_code(404); exit("Not found."); }
?>
<h1>Item #<?= (int) $item["id"] ?></h1>
<p><?= h($item["title"]) ?></p>
<a href="dashboard.php">Back</a>
