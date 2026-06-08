<?php
    require("admin_guard.php");
    require("db.php");

    $komunikat = "";

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: panel_admina.php");
        exit();
    }

    $samochod_id = intval($_GET['id']);

    $sql_car = "SELECT * FROM samochody WHERE id = ?";
    $stmt_car = $pdo->prepare($sql_car);
    $stmt_car->execute([$samochod_id]);
    $auto = $stmt_car->fetch(PDO::FETCH_ASSOC);

    if (!$auto) {
        die("Niestety, podany pojazd nie istnieje w bazie danych.");
    }

    $kategorie = $pdo->query("SELECT * FROM kategorie ORDER BY nazwa ASC")->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edytuj_auto'])) {
        $marka = trim($_POST['marka']);
        $model = trim($_POST['model']);
        $rok_produkcji = intval($_POST['rok_produkcji']);
        $cena_za_dobe = floatval($_POST['cena_za_dobe']);
        $kategoria_id = intval($_POST['kategoria_id']);
        $status = $_POST['status'];
        
        $nazwa_obrazka = $auto['zdjecie']; 

        if (isset($_FILES['zdjecie']) && $_FILES['zdjecie']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['zdjecie']['tmp_name'];
            $file_name = $_FILES['zdjecie']['name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $dozwolone_rozszerzenia = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $dozwolone_rozszerzenia)) {
                $nazwa_obrazka = uniqid('car_', true) . '.' . $ext;
                $path_glowna = "zdjecia/" . $nazwa_obrazka;
                $path_miniaturka = "zdjecia/miniaturki/" . $nazwa_obrazka;

                if (move_uploaded_file($file_tmp, $path_glowna)) {
                    copy($path_glowna, $path_miniaturka);
                }
            } else {
                $komunikat = "<p class='error'>Błąd: Niedozwolony format pliku. Wybierz JPG, JPEG, PNG lub WEBP.</p>";
            }
        }

        if (empty($komunikat)) {
            try {
                $sql_update = "UPDATE samochody 
                               SET marka = ?, model = ?, rok_produkcji = ?, cena_za_dobe = ?, kategoria_id = ?, status = ?, zdjecie = ? 
                               WHERE id = ?";
                $stmt_update = $pdo->prepare($sql_update);
                
                if ($stmt_update->execute([$marka, $model, $rok_produkcji, $cena_za_dobe, $kategoria_id, $status, $nazwa_obrazka, $samochod_id])) {
                    $_SESSION['komunikat'] = "<p class='success'>Dane pojazdu <strong>$marka $model</strong> zostały pomyślnie zaktualizowane!</p>";
                    header("Location: panel_admina.php");
                    exit();
                }
            } catch (PDOException $e) {
                $komunikat = "<p class='error'>Błąd bazy danych podczas zapisu: " . $e->getMessage() . "</p>";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edycja pojazdu - Panel Administratora</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php require("header.php"); ?>
    
    <header>
        <h1>Edycja pojazdu (ID: <?= $auto['id'] ?>)</h1>
    </header>

    <main class="edit-car-container">
        <div class="admin-section">
            <div class="back-link-box">
                <a href="panel_admina.php" class="secondary-link">⬅ Powrót do panelu administratora</a>
            </div>
            
            <h3>Modyfikuj dane pojazdu we flocie</h3>
            <?= $komunikat ?>

            <form method="POST" action="edit.php?id=<?= $auto['id'] ?>" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Marka:</label>
                    <input type="text" name="marka" value="<?= htmlspecialchars($auto['marka']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Model:</label>
                    <input type="text" name="model" value="<?= htmlspecialchars($auto['model']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Rok produkcji:</label>
                    <input type="number" name="rok_produkcji" min="1900" max="<?= date('Y')+1 ?>" value="<?= intval($auto['rok_produkcji']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Cena za dobę (zł):</label>
                    <input type="number" step="0.01" name="cena_za_dobe" value="<?= floatval($auto['cena_za_dobe']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Kategoria / Klasa:</label>
                    <select name="kategoria_id" required>
                        <?php foreach ($kategorie as $kat): ?>
                            <option value="<?= $kat['id'] ?>" <?= $auto['kategoria_id'] == $kat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kat['nazwa']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status pojazdu:</label>
                    <select name="status">
                        <option value="dostepny" <?= $auto['status'] === 'dostepny' ? 'selected' : '' ?>>Dostępny</option>
                        <option value="wypozyczony" <?= $auto['status'] === 'wypozyczony' ? 'selected' : '' ?>>Wypożyczony</option>
                        <option value="serwis" <?= $auto['status'] === 'serwis' ? 'selected' : '' ?>>W serwisie</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Aktualne zdjęcie:</label>
                    <div class="current-car-image-preview">
                        <?php if ($auto['zdjecie']): ?>
                            <img src="zdjecia/miniaturki/<?= htmlspecialchars($auto['zdjecie']) ?>" alt="Aktualne foto" width="120" class="img-thumbnail-inline">
                        <?php else: ?>
                            <small class="text-muted">Brak wgranego zdjęcia pojazdu</small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Zmień zdjęcie (opcjonalnie):</label>
                    <input type="file" name="zdjecie" accept="image/*">
                </div>

                <div class="form-actions-box">
                    <input type="submit" name="edytuj_auto" class="btn btn-primary" value="Zapisz zmiany w pojeździe">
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