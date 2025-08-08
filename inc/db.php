<?php
declare(strict_types=1);

$databaseHost = getenv('DB_HOST') ?: '127.0.0.1';
$databaseUser = getenv('DB_USER') ?: 'root';
$databasePass = getenv('DB_PASS') ?: '';
$databaseName = getenv('DB_NAME') ?: 'list';

$mysqli = @new mysqli($databaseHost, $databaseUser, $databasePass, $databaseName);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

$mysqli->set_charset('utf8mb4');

function db(): mysqli {
    global $mysqli;
    return $mysqli;
}

