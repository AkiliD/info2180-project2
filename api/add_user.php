<?php
// Creates a new user from the New User form. Administrators only.

session_start();

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
        'message' => 'Only administrators can add users.'
    ]);
    exit;
}

require_once __DIR__ . '/../db.php';

// Read the form fields (sent by FormData)
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

// Validate on the server as well, because the browser checks can be bypassed
$errors = [];

if ($firstname === '' || mb_strlen($firstname) > 50) {
    $errors['firstname'] = 'Please enter a first name (50 characters or fewer).';
}

if ($lastname === '' || mb_strlen($lastname) > 50) {
    $errors['lastname'] = 'Please enter a last name (50 characters or fewer).';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
    $errors['email'] = 'Please enter a valid email address.';
}

// At least 8 characters, with a number, a lowercase letter and a capital letter
if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors['password'] = 'Password must be at least 8 characters with a number, a lowercase letter and a capital letter.';
}

if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors['role'] = 'Please choose a valid role.';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => reset($errors),
        'errors' => $errors
    ]);
    exit;
}

try {
    // Email addresses must be unique
    $check = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $check->execute([':email' => $email]);

    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'A user with that email address already exists.',
            'errors' => ['email' => 'A user with that email address already exists.']
        ]);
        exit;
    }

    // Store only a hash of the password, never the password itself
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, lastname, password, email, role)
            VALUES (:firstname, :lastname, :password, :email, :role)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':password' => $hash,
        ':email' => $email,
        ':role' => $role
    ]);

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'User created successfully.',
        'user' => [
            'id' => (int) $conn->lastInsertId(),
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'role' => $role
        ]
    ]);
} catch (PDOException $e) {
    error_log('Add user error: ' . $e->getMessage());

    // 23000 = duplicate email slipped through at the same moment
    if ($e->getCode() === '23000') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'A user with that email address already exists.'
        ]);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'A server error occurred. Please try again.'
    ]);
}
