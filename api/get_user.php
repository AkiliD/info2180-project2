<?php
// Returns the list of users as JSON. Administrators only.

session_start();

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Must be logged in
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'You are not logged in. You must be logged in to access this resource.'
    ]);
    exit;
}

// Must be an administrator
if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Only administrators can view users.'
    ]);
    exit;
}

require_once __DIR__ . '/../db.php';

try {
    // The password column is never selected
    $sql = "SELECT id, firstname, lastname, email, role, created_at
            FROM users
            ORDER BY firstname, lastname";

    $stmt = $conn->query($sql);

    echo json_encode([
        'success' => true,
        'users' => $stmt->fetchAll()
    ]);
} catch (PDOException $e) {
    error_log('Get users error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'A server error occurred. Please try again.'
    ]);
}
