<?php
    require("admin_guard.php");
    require("db.php");

    $komunikat = "";

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: panel_admina.php");
        exit();
    }

    $user_id_to_edit = intval($_GET['id']);

    $sql_user = "SELECT u.id, u.login, u.email, p.imie, p.nazwisko, p.pesel, p.data_urodzenia, p.adres_zamieszkania, p.kod_pocztowy, p.miasto 
                 FROM uzytkownicy u 
                 LEFT JOIN dane_uzytkownikow p ON u.id = p.uzytkownik_id 
                 WHERE u.id = ?";
    $stmt_user = $pdo->prepare($sql_user);
    $stmt_user->execute([$user_id_to_edit]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if (!$user_data) {
        die("Niestety, podany użytkownik nie istnieje w bazie danych.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['zapisz_uzytkownika'])) {
        $email = trim($_POST['email']);
        $imie = trim($_POST['imie']);
        $nazwisko = trim($_POST['nazwisko']);
        $pesel = trim($_POST['pesel']);
        $data_urodzenia = !empty($_POST['data_urodzenia']) ? $_POST['data_urodzenia'] : null;
        $adres = trim($_POST['adres_zamieszkania']);
        $kod_pocztowy = trim($_POST['kod_pocztowy']);
        $miasto = trim($_POST['miasto']);

        try {
            $pdo->beginTransaction();

            $sql_update_core = "UPDATE uzytkownicy SET email = ? WHERE id = ?";
            $pdo->prepare($sql_update_core)->execute([$email, $user_id_to_edit]);

            $sql_check_profile = "SELECT 1 FROM dane_uzytkownikow WHERE uzytkownik_id = ?";
            $stmt_check = $pdo->prepare($sql_check_profile);
            $stmt_check->execute([$user_id_to_edit]);

            if ($stmt_check->fetch()) {
                $sql_profile_action = "UPDATE dane_uzytkownikow 
                                       SET imie = ?, nazwisko = ?, pesel = ?, data_urodzenia = ?, adres_zamieszkania = ?, kod_pocztowy = ?, miasto = ? 
                                       WHERE uzytkownik_id = ?";
                $params = [$imie, $nazwisko, $pesel, $data_urodzenia, $adres, $kod_pocztowy, $miasto, $user_id_to_edit];
            } else {
                $sql_profile_action = "INSERT INTO dane_uzytkownikow (imie, nazwisko, pesel, data_urodzenia, adres_zamieszkania, kod_pocztowy, miasto, uzytkownik_id) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $params = [$imie, $nazwisko, $pesel, $data_urodzenia, $adres, $kod_pocztowy, $miasto, $user_id_to_edit];
            }

            $pdo->prepare($sql_profile_action)->execute($params);

            $pdo->commit();

            $_SESSION['komunikat'] = "<p class='success'>Dane użytkownika <strong>" . htmlspecialchars($user_data['login']) . "</strong> zostały zaktualizowane!</p>";
            header("Location: panel_admina.php");
            exit();

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $komunikat = "<p class='error'>Błąd bazy danych podczas zapisu: " . $e->getMessage() . "</p>";
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edycja Użytkownika - Panel Administratora</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php require("header.php"); ?>
    
    <header>
        <h1>Edycja profilu użytkownika (ID: <?= $user_data['id'] ?>)</h1>
    </header>

    <main class="edit-user-container">
        <div class="admin-section">
            <div class="back-link-box">
                <a href="panel_admina.php" class="secondary-link">⬅ Powrót do panelu administratora</a>
            </div>
            
            <h3>Modyfikuj dane konta oraz informacje profilowe <br>(Login: <?= htmlspecialchars($user_data['login']) ?>)</h3>
            <?= $komunikat ?>

            <form method="POST" action="edit_user.php?id=<?= $user_data['id'] ?>">
                
                <div class="form-group">
                    <label>Adres E-mail:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user_data['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Imię:</label>
                    <input type="text" name="imie" value="<?= htmlspecialchars($user_data['imie'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Nazwisko:</label>
                    <input type="text" name="nazwisko" value="<?= htmlspecialchars($user_data['nazwisko'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Numer PESEL:</label>
                    <input type="text" name="pesel" maxlength="11" value="<?= htmlspecialchars($user_data['pesel'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Data urodzenia:</label>
                    <input type="date" name="data_urodzenia" value="<?= htmlspecialchars($user_data['data_urodzenia'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Adres zamieszkania:</label>
                    <input type="text" name="adres_zamieszkania" value="<?= htmlspecialchars($user_data['adres_zamieszkania'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Kod pocztowy:</label>
                    <input type="text" name="kod_pocztowy" value="<?= htmlspecialchars($user_data['kod_pocztowy'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Miasto:</label>
                    <input type="text" name="miasto" value="<?= htmlspecialchars($user_data['miasto'] ?? '') ?>">
                </div>

                <div class="form-actions-box">
                    <input type="submit" name="zapisz_uzytkownika" class="btn btn-primary" value="Zapisz zmiany profilu">
                    <a href="panel_admina.php" class="btn btn-delete">Anuluj</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>
</body>
</html>