<?php
    require("db.php");

    $error = "";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $login = trim($_POST["login"]);
        $haslo = $_POST["haslo"];
        $email = trim($_POST["email"]);

        $imie = trim($_POST["imie"]);
        $nazwisko = trim($_POST["nazwisko"]);
        $pesel = trim($_POST["pesel"]);
        $data_urodzenia = !empty($_POST["data_urodzenia"]) ? $_POST["data_urodzenia"] : null;
        $adres = trim($_POST["adres_zamieszkania"]);
        $kod_pocztowy = trim($_POST["kod_pocztowy"]);
        $miasto = trim($_POST["miasto"]);

        $hashed_password = password_hash($haslo, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $sql_user = "INSERT INTO uzytkownicy (login, haslo, email, is_admin) VALUES (?, ?, ?, 0)";
            $stmt_user = $pdo->prepare($sql_user);
            $stmt_user->execute([$login, $hashed_password, $email]);

            $uzytkownik_id = $pdo->lastInsertId();

            $sql_dane = "INSERT INTO dane_uzytkownikow (uzytkownik_id, imie, nazwisko, pesel, data_urodzenia, adres_zamieszkania, kod_pocztowy, miasto) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_dane = $pdo->prepare($sql_dane);
            $stmt_dane->execute([$uzytkownik_id, $imie, $nazwisko, $pesel, $data_urodzenia, $adres, $kod_pocztowy, $miasto]);

            $pdo->commit();

            header("Location: login.php");
            exit();

        } catch(PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = "<p class='error'>Błąd rejestracji! Wybrany login lub e-mail może być już zajęty.</p>";
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <main>
        <div class="logowanie rejestracja-container">
            <h1>Zarejestruj się</h1>
            
            <?php if(!empty($error)) echo $error; ?>

            <form action="registration.php" method="POST">
                
                <fieldset class="form-fieldset">
                    <legend>Dane konta</legend>
                    
                    <div class="form-group">
                        <label>Login:</label>
                        <input type="text" name="login" required placeholder="Wpisz swój login">
                    </div>

                    <div class="form-group">
                        <label>Hasło:</label>
                        <input type="password" name="haslo" required placeholder="Min. 6 znaków">
                    </div>

                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required placeholder="np. jan.kowalski@example.pl">
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Dane osobowe i adresowe</legend>

                    <div class="form-group">
                        <label>Imię:</label>
                        <input type="text" name="imie" required placeholder="np. Jan">
                    </div>

                    <div class="form-group">
                        <label>Nazwisko:</label>
                        <input type="text" name="nazwisko" required placeholder="np. Kowalski">
                    </div>

                    <div class="form-group">
                        <label>Numer PESEL:</label>
                        <input type="text" name="pesel" maxlength="11" minlength="11" required placeholder="11 cyfr">
                    </div>

                    <div class="form-group">
                        <label>Data urodzenia:</label>
                        <input type="date" name="data_urodzenia" required>
                    </div>

                    <div class="form-group">
                        <label>Adres zamieszkania:</label>
                        <input type="text" name="adres_zamieszkania" required placeholder="ul. Wiejska 10/2">
                    </div>

                    <div class="form-group">
                        <label>Kod pocztowy:</label>
                        <input type="text" name="kod_pocztowy" maxlength="6" required placeholder="np. 00-001">
                    </div>

                    <div class="form-group">
                        <label>Miasto:</label>
                        <input type="text" name="miasto" required placeholder="np. Warszawa">
                    </div>
                </fieldset>

                <div class="form-actions">
                    <input type="submit" value="Zarejestruj się" class="btn btn-primary">
                </div>
            </form>
            
            <p class="login-redirect-text">Masz już konto? <a href="login.php" class="powrot">Zaloguj się</a></p><br>
            <p><a href="index.php" class="powrot"><- Powrót do strony głównej</a></p>
        </div>
    </main>
    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>
</body>
</html>