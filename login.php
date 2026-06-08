<?php
    require("db.php");
    session_start();

    $error = "";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $login = $_POST["login"];
        $haslo = $_POST["haslo"];

        $sql = "SELECT id, login, haslo, is_admin FROM uzytkownicy WHERE login = ?";
        $stmt = $pdo -> prepare($sql);
        $stmt -> execute([$login]);
        $user = $stmt -> fetch();

        if($user && password_verify($haslo, $user["haslo"])){
            $_SESSION["login"] = $user["login"];
            $_SESSION["is_admin"] = $user["is_admin"];
            $_SESSION["id"] = $user["id"];

            header("Location: index.php");
            exit;
        }else{
            $error = "Błędny login lub hasło.";
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie...</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <main>
        <div class="logowanie">
            <h1>Logowanie</h1>
            <form action="" method="post">
                <label>Login:</label>
                <input type="text" name="login" required>
                <label>Hasło:</label>
                <input type="password" name="haslo" required>
                <p class="error"><?php if($error) echo "$error"; ?></p>
                <input type="submit" value="Zaloguj się">
            </form>
            <p>Nie masz konta? <a href="registration.php" class="powrot">Zarejestruj się</a></p><br>
            <p><a href="index.php" class="powrot"><- Powrót do strony głównej</a></p>
        </div>
    </main>
    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>
</body>
</html>