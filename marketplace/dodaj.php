<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_POST){
    $n = trim($_POST['nazwa']);
    $o = trim($_POST['opis']);
    $c = $_POST['cena'];
    $uid = $_SESSION['user_id'];

    if(empty($n) || empty($c)){
        echo "Nazwa i cena są wymagane";
    } else {
        $stmt = $conn->prepare("INSERT INTO produkty(nazwa,opis,cena,user_id) VALUES(?,?,?,?)");
        $stmt->bind_param("ssdi", $n, $o, $c, $uid);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }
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
        <input type="number" name="cena" placeholder="Cena"><br>
        <button>Dodaj</button>
    </form>
</body>
</html>
