
<?php
// Cookie settings must be configured before session_start().
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false, // Localhost HTTP only
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();


// Security headers
header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
     . "object-src 'none'; base-uri 'self'; frame-ancestors 'none'");

header('X-Content-Type-Options: nosniff');

header('Referrer-Policy: strict-origin-when-cross-origin');

header('Strict-Transport-Security: max-age=31536000; includeSubDomains');


require_once __DIR__ . '/../config.php';

// Prevent cached dashboard pages.
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

function require_login(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit;
    }
}
