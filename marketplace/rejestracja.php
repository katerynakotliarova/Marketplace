<?php
require "db.php";

if ($_POST) {
    $login = $_POST['login'];
    $email = $_POST['email'];
    $haslo = password_hash($_POST['haslo'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO uzytkownicy(login,email,haslo) VALUES('$login','$email','$haslo')");

    header("Location: login.php");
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
        <h2>Rejestracja</h2>
        <input name="login" placeholder="Login"><br>
        <input name="email" placeholder="E-mail"><br>
        <input type="password" name="haslo" placeholder="Hasło"><br>
        <button>Zarejestruj</button>
        <p>Masz juz konto? <a href="login.php">Zaloguj się!</a></p>
        <p><a href="index.php">Powrót do strony głównej</a></p>
    </form>
</body>
</html>
