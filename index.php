<?php
header('Content-Type: application/json');

$interval = 1800; // 30 Minute
$salt = "INDRA_VARMA_786"; 
$timestamp = floor(time() / $interval);
$key = substr(md5($timestamp . $salt), 0, 8);

echo json_encode([
    "status" => "success",
    "current_key" => strtoupper($key)
]);
