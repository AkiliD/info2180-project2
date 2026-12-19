<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/response_helper.php";
require_once __DIR__ . "/contact_helper.php";

// Validate that the contact ID is a positive integer.
$contact_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

// If 'id' value is null or invalid
if ( $contact_id === false){ 
    errorResponse(400, "A valid contact ID is required.");
} 

/*  SQL statement for querying database:
    First statement is to check if client exists
    Second statement is to check for notes: 
        A join is used to retrieve user's associated with the created note.
*/
require_once __DIR__ . "/../db.php"; // Create link once id is validated. 

$sql_user_check = "SELECT id FROM contacts WHERE id = :contact_id";

$sql_notes = "SELECT
    n.id,
    CONCAT(u.firstname, ' ', u.lastname) AS author_name,
    n.comment,
    n.created_at
FROM notes n
INNER JOIN users u ON n.created_by = u.id
WHERE contact_id = :contact_id
ORDER BY n.id DESC"; //

/*
    Returns all matching notes, if none exists returns an empty array. 
*/
try {
    // Check if client exists
    if (!contactExists($conn, $contact_id)){
    errorResponse(404, "Contact not found"); // No contact found, error response. 
    }

    // Retrieve all notes if contact is found.
    $notes = selectAll($conn, $sql_notes, ["contact_id" => $contact_id]);

    if (count($notes) > 0) {
        sendResponse(200, ['notes' => $notes]); // Successful - at least one note returned
    } else {
        sendResponse(200, ['notes' => $notes]); // Successful query, but no notes found
    }   
} 
catch (PDOException $e) {
    errorResponse(500, "An unexpected error occurred while retrieving the contact notes."); // Database connection or SQL syntax issues. 
}
