<?php
require __DIR__ . "/../db.php";

// cookie settings have to be set before session_start()
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
