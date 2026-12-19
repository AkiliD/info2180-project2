
<?php

$host = "localhost";
$dbname = "dolphin_crm";
$username = "root";
$password = ""; // To be updated to match configured password. Schema to be updated to create a default user to be used by all. 

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Set error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get database results as associative arrays
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    http_response_code(500);
    exit("Database connection failed.");
}


/* Function used to abstract the prepare and execute steps used in the 
    select and execute functions.
*  $sql takes the SQL statement string with binded params: eg. SELECT * FROM users WHERE id = :user_id
*  $param takes an array with the binding pairings: eg [user_id => $contact_id]
*/
function prepareAndExecute(PDO $conn, string $sql, array $param=[]): PDOStatement
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($param);
    return $stmt;
}

/* Function used to simplify the logic of completing a SELECT query, 
    and returns and array of ALL results. 
*/ 
function selectAll(PDO $conn, string $sql, array $param=[]): array
{
    return prepareAndExecute($conn, $sql, $param)->fetchAll();
}

/* Function used to simplify the logic of completing a SELECT query, 
    and returns and array of only the top result (singular). 
*/ 
function selectOne(PDO $conn, string $sql, array $param=[]): array|bool
{
    return prepareAndExecute($conn, $sql, $param)->fetch();
}

/* Function used to simplify the logic of completing a INSERT or UPDATE queries and 
    returns a count of updated/inserted entires
*/ 
function execute(PDO $conn,string $sql, array $param=[]): int 
{
    return prepareAndExecute($conn, $sql, $param)->rowCount();
}


