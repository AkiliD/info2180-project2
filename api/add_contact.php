<?php
// Creates a contact. POST (multipart/form-data, urlencoded or JSON body).

require_once __DIR__ . '/auth.php';   // starts the session, returns 401 JSON if not logged in
require_once __DIR__ . '/../db.php';

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Invalid request method.']);
}

// Accept FormData (same as add_user) and fall back to a JSON body.
$input = $_POST;
if (!$input) {
    $decoded = json_decode(file_get_contents('php://input'), true);
    $input = is_array($decoded) ? $decoded : [];
}

// ---- Sanitize: trim and collapse whitespace. Output is escaped on the client
// (textContent), and every query below is a PDO prepared statement. ----
function clean($value): string
{
    $value = is_string($value) ? trim($value) : '';
    return preg_replace('/\s+/u', ' ', $value) ?? '';
}

$title       = clean($input['title']       ?? '');
$firstname   = clean($input['firstname']   ?? '');
$lastname    = clean($input['lastname']    ?? '');
$email       = clean($input['email']       ?? '');
$telephone   = clean($input['telephone']   ?? '');
$company     = clean($input['company']     ?? '');
$type        = clean($input['type']        ?? '');
$assignedRaw = clean($input['assigned_to'] ?? '');

// ---- Validate ----
$errors = [];

$allowedTitles = ['Mr', 'Mrs', 'Ms', 'Miss', 'Dr', 'Prof'];
$allowedTypes  = ['Sales Lead', 'Support'];
$namePattern   = "/^\p{L}[\p{L}\p{M} '.\-]*$/u";

if (!in_array($title, $allowedTitles, true)) {
    $errors['title'] = 'Please choose a valid title.';
}

foreach (['firstname' => [$firstname, 'First name'], 'lastname' => [$lastname, 'Last name']] as $field => [$value, $label]) {
    if ($value === '') {
        $errors[$field] = "$label is required.";
    } elseif (mb_strlen($value) > 50 || !preg_match($namePattern, $value)) {
        $errors[$field] = "$label must be letters only (max 50 characters).";
    }
}

if ($email === '') {
    $errors['email'] = 'Email is required.';
} elseif (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

// Telephone and company are optional, but validated when provided.
if ($telephone !== '' && !preg_match('/^[0-9+()\-. ]{7,20}$/', $telephone)) {
    $errors['telephone'] = 'Telephone may only contain digits, spaces and + ( ) - . (7-20 characters).';
}

if ($company !== '') {
    if (mb_strlen($company) > 100) {
        $errors['company'] = 'Company must be 100 characters or fewer.';
    } elseif (preg_match('/[<>\x00-\x1F\x7F]/', $company)) {
        $errors['company'] = 'Company contains characters that are not allowed.';
    }
}

if (!in_array($type, $allowedTypes, true)) {
    $errors['type'] = 'Please choose Sales Lead or Support.';
}

$assignedTo = null;
if ($assignedRaw === '' || !ctype_digit($assignedRaw)) {
    $errors['assigned_to'] = 'Please choose who this contact is assigned to.';
} else {
    $assignedTo = (int) $assignedRaw;
}

if ($errors) {
    respond(422, [
        'success' => false,
        'message' => 'Please fix the highlighted fields.',
        'errors'  => $errors
    ]);
}

try {
    // The assignee must be a real user.
    $stmt = $conn->prepare('SELECT 1 FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $assignedTo]);
    if (!$stmt->fetchColumn()) {
        respond(422, [
            'success' => false,
            'message' => 'Please fix the highlighted fields.',
            'errors'  => ['assigned_to' => 'That user does not exist.']
        ]);
    }

    // contacts.email is UNIQUE in schema.sql, so give a friendly message instead of a DB error.
    $stmt = $conn->prepare('SELECT 1 FROM contacts WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    if ($stmt->fetchColumn()) {
        respond(409, [
            'success' => false,
            'message' => 'Please fix the highlighted fields.',
            'errors'  => ['email' => 'A contact with this email already exists.']
        ]);
    }

    $stmt = $conn->prepare(
        'INSERT INTO contacts
            (title, firstname, lastname, email, telephone, company, type,
             assigned_to, created_by, created_at, updated_at)
         VALUES
            (:title, :firstname, :lastname, :email, :telephone, :company, :type,
             :assigned_to, :created_by, NOW(), NOW())'
    );
    $stmt->execute([
        ':title'       => $title,
        ':firstname'   => $firstname,
        ':lastname'    => $lastname,
        ':email'       => $email,
        ':telephone'   => $telephone,
        ':company'     => $company,
        ':type'        => $type,
        ':assigned_to' => $assignedTo,
        ':created_by'  => $_SESSION['user_id'],
    ]);

    respond(201, [
        'success'    => true,
        'message'    => 'Contact added successfully.',
        'contact_id' => (int) $conn->lastInsertId()
    ]);
} catch (PDOException $e) {
    error_log('add_contact error: ' . $e->getMessage());

    // 23000 = integrity violation (e.g. a duplicate slipped in between the check and the insert)
    if ($e->getCode() === '23000') {
        respond(409, [
            'success' => false,
            'message' => 'Please fix the highlighted fields.',
            'errors'  => ['email' => 'A contact with this email already exists.']
        ]);
    }

    respond(500, ['success' => false, 'message' => 'A server error occurred. Please try again.']);
}
