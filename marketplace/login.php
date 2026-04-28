<?php
require "db.php";

if ($_POST) {
    $login = trim($_POST['login']);
    $haslo = $_POST['haslo'];

    if(empty($login) || empty($haslo)){
        echo "Wszystkie pola są wymagane";
    } else {
        $stmt = $conn->prepare("SELECT * FROM uzytkownicy WHERE login=?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();

        if ($user && password_verify($haslo, $user['haslo'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            header("Location: index.php");
            exit;
        } else {
            echo "Błędne dane";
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
        <h2>Logowanie</h2>
        <input name="login" placeholder="Login"><br>
        <input type="password" name="haslo" placeholder="Hasło"><br>
        <button>Zaloguj</button>
        <p>Nie masz konta? <a href="rejestracja.php">Zarejestruj się!</a></p>
        <p><a href="index.php">Powrót do strony głównej</a></p>
    </form>
</body>
</html>
