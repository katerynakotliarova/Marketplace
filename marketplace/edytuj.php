<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM produkty WHERE id=$id");
$p = $res->fetch_assoc();

// zabezpieczenie, tylko właściciel
if($p['user_id'] != $_SESSION['user_id']){
    header("Location: index.php");
}

if($_POST){
    $n = $_POST['nazwa'];
    $o = $_POST['opis'];
    $c = $_POST['cena'];

    $conn->query("UPDATE produkty SET nazwa='$n', opis='$o', cena='$c' WHERE id=$id");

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
    <main>
        <form method="post">
            <h2>Edycja produktu</h2>
            <input name="nazwa" value="<?= $p['nazwa'] ?>"><br><br>

            <textarea name="opis"><?= $p['opis'] ?></textarea><br><br>

            <input name="cena" value="<?= $p['cena'] ?>"><br><br>

            <button>Zapisz zmiany</button>
        </form>
    </main>
</body>
</html>