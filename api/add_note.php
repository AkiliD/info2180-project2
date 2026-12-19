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


$comment = $_POST['comment'] ?? null;

if(!is_string($comment) || trim($comment) === ""){      // 400 Error if comment is blank or not a string. 
    errorResponse(400, "A valid comment is required.");
}

$comment = trim($comment);

if (strlen($comment) > 65535){ // Databse uses TEXT datatable for notes whith has a max of 65535 bytes
    errorResponse(400, "Comment exceeds the maximum permitted length");
}

$user_id = $_SESSION['user_id'] ?? null;          // Retrieved user_id from $_SESSION (stored from login.php)

require_once __DIR__ . "/../db.php"; // Create link to DB as all inputs are valid


try {
    // Check database if contact exists
    if (!contactExists($conn, $contact_id)) {
        errorResponse(404, "Contact not found");
    }
    
    // Start transaction and commit should both queries be sucessful
    $conn->beginTransaction();
    $notes_inserted = postNote($conn, $contact_id, $comment, $user_id);    //store the number of records updated.
    updateContactTimestamp($conn, $contact_id);
    $conn->commit();                           
    sendResponse(201, ['records_updated' => $notes_inserted]);

} catch (PDOException $e) {
    if($conn->inTransaction()) {    // If inTransaction() not checked, $conn->rollBack() might produce an additional exception
        $conn->rollBack();
    }    
    errorResponse(500, "An unexpected error occurred while posting your note"); // Likely database connection or SQL syntax issues. 

} 

