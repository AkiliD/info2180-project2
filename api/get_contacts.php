<?php
// Returns the contacts shown on the dashboard.
// GET ?filter=all | sales | support | mine   (default: all)

require_once __DIR__ . '/auth.php';   // starts the session, returns 401 JSON if not logged in
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$filter = $_GET['filter'] ?? 'all';

// The WHERE clause comes from a fixed allow-list, never from user input.
// The only user-influenced values (type, user id) are bound as parameters.
$where  = '';
$params = [];

switch ($filter) {
    case 'all':
        break;
    case 'sales':
        $where = 'WHERE type = :type';
        $params[':type'] = 'Sales Lead';
        break;
    case 'support':
        $where = 'WHERE type = :type';
        $params[':type'] = 'Support';
        break;
    case 'mine':
        $where = 'WHERE assigned_to = :user_id';
        $params[':user_id'] = $_SESSION['user_id'];
        break;
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid filter.']);
        exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT id, title, firstname, lastname, email, company, type
         FROM contacts
         $where
         ORDER BY created_at DESC, id DESC"
    );
    $stmt->execute($params);

    echo json_encode([
        'success'  => true,
        'filter'   => $filter,
        'contacts' => $stmt->fetchAll()
    ]);
} catch (PDOException $e) {
    error_log('get_contacts error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load contacts.']);
}
