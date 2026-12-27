<?php

// Takes the place of the API: keeps the requests and answers one by one.

declare(strict_types=1);

$folder = getenv('API_FOLDER');
file_put_contents("$folder/requests", json_encode([
    'request' => "{$_SERVER['REQUEST_METHOD']} {$_SERVER['REQUEST_URI']}",
    'headers' => array_change_key_case(getallheaders()),
    'body' => file_get_contents('php://input'),
]) . "\n", FILE_APPEND);

$answers = json_decode(file_get_contents("$folder/answers"), true);
$answer = array_shift($answers);
file_put_contents("$folder/answers", json_encode($answers));
if ($answer === null) {
    // Without an answer the request hangs, longer than a test waits.
    sleep(7);
    return;
}
http_response_code($answer['status']);
foreach ($answer['headers'] as $header) {
    header($header);
}
echo json_encode($answer['body']);
