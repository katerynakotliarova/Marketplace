<?php
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM produkty WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if(!$p || $p['user_id'] != $_SESSION['user_id']){
    die("Brak dostępu");
}

if($_POST){
    $n = trim($_POST['nazwa']);
    $o = trim($_POST['opis']);
    $c = $_POST['cena'];

    $stmt = $conn->prepare("UPDATE produkty SET nazwa=?, opis=?, cena=? WHERE id=?");
    $stmt->bind_param("ssdi", $n, $o, $c, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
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

            <input type="number" name="cena" value="<?= $p['cena'] ?>"><br><br>

            <button>Zapisz zmiany</button>
        </form>
    </main>
</body>
</html>