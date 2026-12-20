<?php
// Returns every user (id + name only) for the "Assigned To" dropdown.
// Any logged-in user may call this (unlike get_user.php, which is Admin-only),
// because Members also need to assign contacts when they create them.

require_once __DIR__ . '/auth.php';   // starts the session, returns 401 JSON if not logged in
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

try {
    $stmt = $conn->prepare(
        'SELECT id, firstname, lastname
         FROM users
         ORDER BY firstname ASC, lastname ASC'
    );
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'users'   => $stmt->fetchAll()
    ]);
} catch (PDOException $e) {
    error_log('get_assignees error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load users.']);
}
