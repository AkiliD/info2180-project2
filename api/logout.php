<?php

session_start();

header('Content-Type: application/json');

//clear all session variables
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$_SESSION =[];

//delete the session cookie if none exists
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', time() - 42000, $params['path'], 
    $params['domain'], $params['secure'], $params['httponly']);

}

//destroy the active session
session_destroy();
echo json_encode([
    'success' => true,
    'message' => 'Logout successful.'
]);