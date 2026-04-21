<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$id = $_GET['id'];
$uid = $_SESSION['user_id'];

$p = $conn->query("SELECT * FROM produkty WHERE id=$id")->fetch_assoc();

if($p['user_id'] != $uid){
    $conn->query("INSERT INTO zakupy(produkt_id,kupujacy_id) VALUES($id,$uid)");

    $conn->query("UPDATE produkty SET status='sprzedany' WHERE id=$id");
}

header("Location: index.php");