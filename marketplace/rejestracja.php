<?php
require "db.php";

if ($_POST) {
    $login = trim($_POST['login']);
    $email = trim($_POST['email']);
    $haslo = $_POST['haslo'];

    if(empty($login) || empty($email) || empty($haslo)){
        echo "Wszystkie pola są wymagane";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Niepoprawny email";
    } else {
        $hasloHash = password_hash($haslo, PASSWORD_DEFAULT);

        try {
    $stmt = $conn->prepare("INSERT INTO uzytkownicy(login,email,haslo) VALUES(?,?,?)");
    $stmt->bind_param("sss", $login, $email, $hasloHash);
    $stmt->execute();

    header("Location: login.php");
    exit;

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        echo "Login lub email już istnieje";
    } else {
        echo "Błąd: " . $e->getMessage();
    }
}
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
