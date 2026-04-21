<?php require "db.php"; ?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="name">Marketplace</div>

        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
            Witaj <?= $_SESSION['login'] ?>
                <a href="logout.php">Wyloguj</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="rejestracja.php">Rejestracja</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">

        <div class="sidebar">
            <h3 class="name">Użytkownicy</h3>
            <?php
            $u = $conn->query("SELECT login, email FROM uzytkownicy");
            while($x = $u->fetch_assoc()){
                echo "<p>".$x['login']." | ".$x['email']."</p>";
            }
            ?>
        </div>

        <div class="main">
            <h2 class="name2">Produkty</h2>
            <div class="Produkty">
                <?php
                    $res = $conn->query("SELECT p.*, u.login FROM produkty p JOIN uzytkownicy u ON p.user_id=u.id");

                    if($res->num_rows == 0){
                        echo "Brak produktów";
                    }

                    while($p = $res->fetch_assoc()):
                ?>

                <div class="product">
                    <h3><?= $p['nazwa'] ?></h3>
                    <p><span>Opis:</span> <?= $p['opis'] ?></p>
                    <p><span>Cena:</span> <?= $p['cena'] ?> zł</p>
                    <p><span>Sprzedawca:</span> <?= $p['login'] ?></p>
                    <p><span>Status:</span> <?= $p['status'] ?></p>

                    <?php if(isset($_SESSION['user_id'])): ?>

                    <?php if($_SESSION['user_id'] == $p['user_id']): ?>
                        <a href="edytuj.php?id=<?= $p['id'] ?>"><button>Edytuj</button></a>
                        <a href="usun.php?id=<?= $p['id'] ?>" onclick="return confirm('Czy na pewno chcesz usunąć?')"><button>Usuń</button></a>

                    <?php elseif($p['status'] == 'dostepny'): ?>
                        <a href="kup.php?id=<?= $p['id'] ?>"><button>Kup</button></a>

                    <?php else: ?>
                        <button disabled>Sprzedane</button>
                    <?php endif; ?>

                    <?php else: ?>
                        <a href="login.php"><button>Kup</button></a>
                    <?php endif; ?>
                </div>

                <?php endwhile; ?>
            </div>
            <div class="dodaj">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dodaj.php"><button>Dodaj</button></a>
                <?php else: ?>
                    <a href="login.php"><button>Dodaj</button></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>