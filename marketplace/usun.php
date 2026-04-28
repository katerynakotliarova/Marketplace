<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = (int)$_POST['id'];
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT user_id FROM produkty WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if(!$p || $p['user_id'] != $uid){
    die("Brak uprawnień");
}

$stmt = $conn->prepare("DELETE FROM produkty WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");