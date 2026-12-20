<?php

/*
* response_helper.php is a helper used to generate HTTP responses
* Use errorResponse() for error responses
* Use sendResponse() for responses with http code within the 200 range. 
*/


function sendResponse(int $statusCode, array $data) : never
{
    http_response_code($statusCode);

    $data['success'] = ($statusCode >= 200 && $statusCode < 300);

    echo json_encode($data);

    exit;
}


function errorResponse(int $statusCode, string $message) : never
{
    sendResponse(
        $statusCode, 
        ['message' => $message]
    );
}
