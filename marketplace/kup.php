<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = (int)$_GET['id'];
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("
    UPDATE produkty 
    SET status='sprzedany' 
    WHERE id=? AND status='dostepny'
");
$stmt->bind_param("i", $id);
$stmt->execute();

if($conn->affected_rows > 0){
    $stmt = $conn->prepare("INSERT INTO zakupy(produkt_id,kupujacy_id) VALUES(?,?)");
    $stmt->bind_param("ii", $id, $uid);
    $stmt->execute();
}

header("Location: index.php");