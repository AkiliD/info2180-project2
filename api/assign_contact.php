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

// Retrieve user_id from session.
$user_id = $_SESSION['user_id'];

require_once __DIR__ . "/../db.php"; // Create link to database if contact_id and user_id inputs are valid

/*  Check if contact to be reassign exists, if they do proceed with the reassignment.
    No transaction management required as reassignment and timestamp update occur
    in one action. */

try {
    if (!contactExists($conn, $contact_id)) {
        errorResponse(404, "Contact not found");
    }

    // If attempt is made to assign user_id to a contact it's already present on
    // no changes will occur. See WHERE clause in the function $sql statement for 
    // more details.
    $contacts_assigned = assignContact($conn, $contact_id, $user_id);
    $message = ($contacts_assigned === 0) ? "Contact already assigned" : "Contact assigned successfully";
    sendResponse(200, ["contacts_assigned" => $contacts_assigned, "message" => $message]);

} catch (PDOException $e) {
    errorResponse(500, "An unexpected error occurred while assigning a user."); // Likely database connection or SQL syntax issues. 

}