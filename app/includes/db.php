<?php
// Shared MySQL connection (mysqli). Credentials come from container env.
// NOTE: mysqli_query() used throughout executes a SINGLE statement, so
// classic stacked queries (q1; q2;) do NOT work here — the SQLi demos
// rely on UNION / boolean / INTO OUTFILE inside one statement instead.
$DB_HOST = getenv('DB_HOST') ?: 'db';
$DB_USER = getenv('DB_USER') ?: 'appuser';
$DB_PASS = getenv('DB_PASS') ?: 'apppass';
$DB_NAME = getenv('DB_NAME') ?: 'appdb';

$mysqli = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$mysqli) {
    http_response_code(503);
    die('DB connection failed: ' . mysqli_connect_error());
}
?>
