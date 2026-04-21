<?php
require "db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM produkty WHERE id=$id");

header("Location: index.php");