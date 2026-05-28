<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'sipp_dishub';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    echo "Failed: " . $mysqli->connect_error;
} else {
    echo "Success!";
    $mysqli->query("CREATE TABLE IF NOT EXISTS test_db (id INT)");
    echo " Created table.";
}
