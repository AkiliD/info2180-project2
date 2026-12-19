<?php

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