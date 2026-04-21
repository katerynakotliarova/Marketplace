<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "marketplace");

if ($conn->connect_error) {
    die("Błąd: " . $conn->connect_error);
}

session_start();
?>