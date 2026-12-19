<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/response_helper.php";
require_once __DIR__ . "/contact_helper.php";


// Validate that the contact ID is a positive integer.
$contact_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
$contact_id = 1;
// If 'id' value is null or invalid
if ( $contact_id === false){ 
    errorResponse(400, "A valid contact ID is required.");
} 

require_once __DIR__ . "/../db.php"; // Create link once id is validated. 

// Returns top matching record; if none exists returns false.
try {

    $contact = getContact($conn, $contact_id);  // Retrieve records for id. 

    if ($contact === false){
        errorResponse(404, "Contact not found"); // No contact found, error response. 
    }

    $notes = getNotes($conn, $contact_id); // Retreive notes related to id; no notes returns empty array

    sendResponse(200, ['contact' => $contact, 'notes' => $notes]); // Successful - value returned!
} 
catch (PDOException $e) {
    errorResponse(500, "An unexpected error occurred while retrieving the contact."); // Likely database connection or SQL syntax issues. 
}





