<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

if($_POST){
    $n = $_POST['nazwa'];
    $o = $_POST['opis'];
    $c = $_POST['cena'];
    $uid = $_SESSION['user_id'];

    $conn->query("INSERT INTO produkty(nazwa,opis,cena,user_id) VALUES('$n','$o','$c','$uid')");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <link rel="stylesheet" href="stylLoga.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
    <form method="post">
        <h2>Dodaj produkt</h2>
        <input name="nazwa" placeholder="Nazwa"><br>
        <textarea name="opis" placeholder="Opis"></textarea><br>
        <input name="cena" placeholder="Cena"><br>
        <button>Dodaj</button>
    </form>
</body>
</html>
