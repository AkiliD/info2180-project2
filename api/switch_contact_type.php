<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/response_helper.php";
require_once __DIR__ . "/contact_helper.php";

// Check if the POST method is being used to send the request to the endpoint. 
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Allow: POST");
    errorResponse(405, "Invalid request method");
}

// Validate if the contact_id provided is of a valid format.
$contact_id = filter_var($_POST['contact_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]]);

if ($contact_id === false) {
    errorResponse(400, "A valid contact ID is required.");
}

require_once __DIR__ . "/../db.php"; // Create link to database if contact_id and user_id inputs are valid

try {
    if (!contactExists($conn, $contact_id)) {
        errorResponse(404, "Contact not found");
    } 
    $contacts_switched = switchContactType($conn, $contact_id);
    sendResponse(200, ['contacts_switched' => $contacts_switched, 'message' => "Contact type switched"]);
} catch (PDOException $e) {
        errorResponse(500, "An unexpected error occurred while switching a contact's type."); // Likely database connection or SQL syntax issues. 
}