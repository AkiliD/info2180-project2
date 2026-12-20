<?php

/* Function used to check if a client exists by using their user_id to query the database. 
    Returns a bool value.
*/ 
function contactExists(PDO $conn, int $id): bool
{
    $sql = "SELECT id FROM contacts WHERE id = :contact_id";
    return is_array(selectOne($conn, $sql, ["contact_id" => $id]));
}


/*
    Function to used to get a single contact's information. 
*/
function getContact(PDO $conn, int $contact_id): array|bool
{
    $sql = 
        "SELECT
            c.*,
            CONCAT(cn.firstname, ' ', cn.lastname) AS creator_name,
            CONCAT(an.firstname, ' ', an.lastname) AS assignee_name
        FROM contacts c
        INNER JOIN users cn ON c.created_by = cn.id
        INNER JOIN users an ON c.assigned_to = an.id
        WHERE c.id = :contact_id";
    
    return selectOne($conn, $sql, ["contact_id" => $contact_id]);
}

/* Function use to retrive all notes associated with a contact.
*/
function getNotes(PDO $conn, int $contact_id): array
{
    $sql = 
    "SELECT
        n.id,
        CONCAT(u.firstname, ' ', u.lastname) AS author_name,
        n.comment,
        n.created_at
    FROM notes n
    INNER JOIN users u ON n.created_by = u.id
    WHERE n.contact_id = :contact_id
    ORDER BY n.created_at DESC";

    return selectAll($conn, $sql, ["contact_id" => $contact_id]);
}

/* Function use to retrive all contacts in the database. Useful for dashboard.
*/
function getAllContacts(PDO $conn) : array
{
    $sql = 
    "SELECT
        id,
        CONCAT(title, ' ', firstname, ' ', lastname) AS full_name,
        email,
        company,
        type
    FROM contacts";

    return selectAll($conn, $sql);
}

/* Function used to post a comment submitted by a user.
*/
function postNote(PDO $conn, int $contact_id, string $comment, int $user_id) :int
{
    $sql = 
    "INSERT INTO notes
        (contact_id, comment, created_by)
        VALUES (:contact_id, :comment, :user_id)
    ";
    return execute($conn, $sql, ["contact_id" => $contact_id, "comment" => $comment, "user_id" => $user_id]);
}

/* Function use to retrive all contacts in the database. Useful for dashboard.
*/
function updateContactTimestamp(PDO $conn, int $contact_id) : int
{
    $sql = 
    "UPDATE contacts
    SET updated_at = NOW()      /* NOW() is SQL function used to return current datetime. */
    WHERE id = :contact_id;
    ";
    return execute($conn, $sql, ['contact_id' => $contact_id]);
}

/* Function used to assign a user to a contact. 
*/
function assignContact(PDO $conn, int $contact_id, int $user_id) : int
{
    $sql = "UPDATE contacts
    SET updated_at = NOW(), assigned_to = :new_user_id
    WHERE id = :contact_id AND assigned_to <> :current_user_id;
    ";
    return execute($conn, $sql, ['contact_id' => $contact_id, 'new_user_id' => $user_id, 'current_user_id' => $user_id]);
}

/* Function used to switch a contact type from 'Support' to 'Sales Lead' and vice-versa.
*/
function switchContactType(PDO $conn, int $contact_id): int
{
    $sql = 
    "UPDATE contacts
    SET updated_at = NOW(), 
        type = 
            CASE
                WHEN type = 'Support' THEN 'Sales Lead'
                ELSE 'Support'
            END
    WHERE id = :contact_id
    ";
    return execute($conn, $sql, ['contact_id' => $contact_id]);
}