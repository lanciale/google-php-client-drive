<?php
require __DIR__ . '/vendor/autoload.php';
session_start();

if (!empty($_SESSION['access_token'])) {
    $client = new Google\Client();
    $client->revokeToken($_SESSION['access_token']);
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: index.php');
exit;
