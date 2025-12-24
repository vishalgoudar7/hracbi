<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

$loggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
if ($loggedIn && function_exists('checkSessionTimeout') && !checkSessionTimeout()) {
    $loggedIn = false;
}

$response = [
    'logged_in' => $loggedIn
];

if ($loggedIn) {
    $role = $_SESSION['user_role'] ?? '';
    $redirect = 'dashboard.php';
    if ($role === 'admin') {
        $redirect = 'admin_dashboard.php';
    } elseif ($role === 'moderator') {
        $redirect = 'moderator_dashboard.php';
    }

    $response['name'] = $_SESSION['user_name'] ?? 'Member';
    $response['redirect'] = $redirect;
}

echo json_encode($response);
?>
