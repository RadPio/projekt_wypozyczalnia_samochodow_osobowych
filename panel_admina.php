<?php
    require("admin_guard.php");
    require("db.php");

    $komunikat = "";

    if(isset($_SESSION['komunikat'])){
        $komunikat = $_SESSION['komunikat'];
        unset($_SESSION['komunikat']);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nowy_status_admina'])) {
        $user_id_to_change = intval($_POST['uzytkownik_id']);
        $nowy_status_admina = intval($_POST['nowy_status_admina']);

        if ($user_id_to_change == intval($_SESSION['id'])) {
            $komunikat = "<p class='error'>Błąd: Nie możesz odebrać uprawnień samemu sobie!</p>";
        } else {
            $sql_role = "UPDATE uzytkownicy SET is_admin = ? WHERE id = ?";
            $stmt_role = $pdo->prepare($sql_role);
            if ($stmt_role->execute([$nowy_status_admina, $user_id_to_change])) {
                $komunikat = "<p class='success'>Uprawnienia użytkownika zostały zaktualizowane!</p>";
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nowy_status_pojazdu'])) {
        $samochod_id = intval($_POST['samochod_id']);
        $nowy_status = $_POST['nowy_status_pojazdu'];

        $sql_status = "UPDATE samochody SET status = ? WHERE id = ?";
        $stmt_status = $pdo->prepare($sql_status);
        if ($stmt_status->execute([$nowy_status, $samochod_id])) {
            $komunikat = "<p class='success'>Status samochodu został pomyślnie zaktualizowany!</p>";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['zmien_status_wypozyczenia'])) {
        $wypozyczenie_id = intval($_POST['wypozyczenie_id']);
        $akcja = $_POST['akcja'];
        $id_samochodu = intval($_POST['samochod_id']);

        $sql_wyp = "UPDATE wypozyczenia SET status = ? WHERE id = ?";
        $stmt_wyp = $pdo->prepare($sql_wyp);
        
        if ($stmt_wyp->execute([$akcja, $wypozyczenie_id])) {
            $komunikat = "<p class='success'>Zaktualizowano status rezerwacji (ID: $wypozyczenie_id) na: <strong>$akcja</strong>.</p>";

            if ($akcja === 'zaakceptowana') {
                $pdo->prepare("UPDATE samochody SET status = 'wypozyczony' WHERE id = ?")->execute([$id_samochodu]);
            }

            if ($akcja === 'zakonczona' || $akcja === 'odrzucona') {
                $pdo->prepare("UPDATE samochody SET status = 'dostepny' WHERE id = ?")->execute([$id_samochodu]);
            }
        } else {
            $komunikat = "<p class='error'>Wystąpił błąd podczas procesowania wniosku rezerwacji.</p>";
        }
    }

    $kategorie = $pdo->query("SELECT * FROM kategorie ORDER BY nazwa ASC")->fetchAll(PDO::FETCH_ASSOC);

    $sql_samochody = "SELECT s.*, k.nazwa AS kategoria 
                      FROM samochody s 
                      LEFT JOIN kategorie k ON s.kategoria_id = k.id 
                      ORDER BY s.id DESC";
    $samochody = $pdo->query($sql_samochody)->fetchAll(PDO::FETCH_ASSOC);

    $sql_uzytkownicy = "SELECT u.id, u.login, u.is_admin, u.email, p.imie, p.nazwisko, p.pesel, p.data_urodzenia, p.adres_zamieszkania, p.kod_pocztowy, p.miasto 
                        FROM uzytkownicy u 
                        LEFT JOIN dane_uzytkownikow p ON u.id = p.uzytkownik_id 
                        ORDER BY u.login ASC";
    $uzytkownicy = $pdo->query($sql_uzytkownicy)->fetchAll(PDO::FETCH_ASSOC);

    $sql_wypozyczenia = "SELECT w.*, u.login, d.imie, d.nazwisko, s.marka, s.model, s.zdjecie, s.cena_za_dobe
                         FROM wypozyczenia w
                         JOIN uzytkownicy u ON w.uzytkownik_id = u.id
                         LEFT JOIN dane_uzytkownikow d ON u.id = d.uzytkownik_id
                         JOIN samochody s ON w.samochod_id = s.id
                         ORDER BY w.id DESC";
    $wypozyczenia = $pdo -> query($sql_wypozyczenia) -> fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wypożyczalnie samochodów osobowych</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php require("header.php"); ?>
    <header>
        <h1>Panel Administratora</h1>
    </header>
    <main>
        <hr>
        <?= $komunikat ?>
        
        <div class="admin-top-grid">
            
            <div class="left-column">
                <h3>Dodaj nowy pojazd do floty</h3>
                <form method="POST" action="insert_car.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Marka:</label>
                        <input type="text" name="marka" required placeholder="np. Audi">
                    </div>
                    <div class="form-group">
                        <label>Model:</label>
                        <input type="text" name="model" required placeholder="np. A4">
                    </div>
                    <div class="form-group">
                        <label>Rok produkcji:</label>
                        <input type="number" name="rok_produkcji" min="1900" max="<?= date('Y')+1 ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Cena za dobę (zł):</label>
                        <input type="number" step="0.01" name="cena_za_dobe" required>
                    </div>
                    <div class="form-group">
                        <label>Kategoria:</label>
                        <select name="kategoria_id" required>
                            <option value="">-- Wybierz klasę --</option>
                            <?php foreach ($kategorie as $kat): ?>
                                <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nazwa']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="status">
                            <option value="dostepny">Dostępny</option>
                            <option value="serwis">W serwisie</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Zdjęcie:</label>
                        <input type="file" name="zdjecie" accept="image/*">
                    </div>
                    <input type="submit" name="dodaj_auto" class="btn btn-primary" value="Dodaj pojazd">
                </form>
            </div>

            <div class="right-column">
                <h3>Zarządzanie uprawnieniami użytkowników</h3>
                
                <div class="user-management-list">
                    <?php foreach ($uzytkownicy as $user): ?>
                        <div class="user-item">
                            <div>
                                <strong><?= htmlspecialchars($user['login']) ?></strong>
                                <?php if ($user["is_admin"] == 1): ?>
                                    <span class="badge-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge-client">Klient</span>
                                <?php endif; ?>
                                <br>
                                <small style="color:#64748b;">
                                    <?= htmlspecialchars(($user['imie'] ?? '') . ' ' . ($user['nazwisko'] ?? '')) ?: 'Brak danych profilowych' ?>
                                    <?= htmlspecialchars($user['email'] ?? 'Brak adresu email') ?>
                                </small><br>
                                <button class="btn-toggle-details">
                                    Więcej
                                </button>
                                <div class="user-extra-details">
                                    <small>
                                        <strong>Pesel:</strong> <?= htmlspecialchars($user['pesel'] ?? 'Brak danych') ?><br>
                                        <strong>Data urodzenia:</strong> <?= htmlspecialchars($user['data_urodzenia'] ?? 'Brak danych') ?><br>
                                        <strong>Adres:</strong> <?= htmlspecialchars($user['adres_zamieszkania'] ?? 'Brak danych' . ', ') ?><br>
                                        <?=  htmlspecialchars($user['kod_pocztowy'] . ' ' . $user['miasto']) ?>
                                    </small>
                                </div>
                            </div>
                            
                            <form method="POST" action="">
                                <input type="hidden" name="uzytkownik_id" value="<?= $user['id'] ?>">
                                <select name="nowy_status_admina" onchange="this.form.submit()">
                                    <option value="0" <?= $user['is_admin'] == 0 ? 'selected' : '' ?>>Klient</option>
                                    <option value="1" <?= $user['is_admin'] == 1 ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-edit">Edytuj dane</a>
                                <button data-id="<?= $user['id'] ?>" class="btn btn-delete btn-ajax-delete-user">Usuń</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
<hr>
        <div class="section-box">
            <h3>Rejestr wypożyczeń samochodów</h3>
            <table>
                <thead>
                    <tr>
                        <th>Klient</th>
                        <th>Samochód</th>
                        <th>Termin od - do</th>
                        <th>Koszt ogólny</th>
                        <th>Status wniosku</th>
                        <th>Decyzja administratora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($wypozyczenia) > 0): ?>
                        <?php foreach ($wypozyczenia as $wyp): 
                            $data_od = new DateTime($wyp['data_od']);
                            $data_do = new DateTime($wyp['data_do']);
                            $roznica = $data_od->diff($data_do);
                            $dni = $roznica->days;
                            if($dni == 0) $dni = 1; 

                            $cena_calkowita = $dni * floatval($wyp['cena_za_dobe']);
                        ?>
                            <tr class="rezerwacja-row-car-<?= $wyp['samochod_id'] ?>">
                                <td><strong><?= htmlspecialchars($wyp['imie'] . ' ' . $wyp['nazwisko']) ?></strong></td>
                                <td>
                                    <img src="zdjecia/miniaturki/<?= htmlspecialchars($wyp['zdjecie']) ?>" width="40" style="vertical-align:middle; border-radius:3px; margin-right:5px;">
                                    <?= htmlspecialchars($wyp['marka'] . ' ' . $wyp['model']) ?>
                                </td>
                                <td>
                                    <small>Od:</small> <strong><?= $wyp['data_od'] ?></strong><br>
                                    <small>Do:</small> <strong><?= $wyp['data_do'] ?></strong>
                                </td>
                                <td><span style="font-weight:bold; color:#0f172a;"><?= number_format($cena_calkowita, 2, ',', ' ') ?> zł</span></td>
                                <td>
                                    <span class="status-badge status-<?= $wyp['status'] ?>">
                                        <?= ucfirst($wyp['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($wyp['status'] === 'oczekuje'): ?>
                                        <form method="POST" action="panel_admina.php" style="display:inline; gap: 5px;">
                                            <input type="hidden" name="wypozyczenie_id" value="<?= $wyp['id'] ?>">
                                            <input type="hidden" name="samochod_id" value="<?= $wyp['samochod_id'] ?>">
                                            
                                            <button type="submit" name="zmien_status_wypozyczenia" value="1" class="btn-action btn-approve btn-status-change btn-status-approve" onclick="this.form.akcja.value='zaakceptowana';">Akceptuj</button>
                                            <button type="submit" name="zmien_status_wypozyczenia" value="1" class="btn-action btn-reject btn-status-change btn-status-reject" onclick="this.form.akcja.value='odrzucona';">Odrzuć</button>
                                            <input type="hidden" name="akcja" value="">
                                        </form>
                                    <?php elseif ($wyp['status'] === 'zaakceptowana'): ?>
                                        <form method="POST" action="panel_admina.php" style="display:inline;">
                                            <input type="hidden" name="wypozyczenie_id" value="<?= $wyp['id'] ?>">
                                            <input type="hidden" name="samochod_id" value="<?= $wyp['samochod_id'] ?>">
                                            <input type="hidden" name="akcja" value="zakonczona">
                                            <button type="submit" name="zmien_status_wypozyczenia" class="btn-action btn-complete btn-mark-returned">Oznacz jako zwrócony</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color:#64748b; font-size:13px;">Brak akcji (Archiwum)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#64748b;">Brak złożonych rezerwacji w systemie.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="bottom-section">
            <hr>
            <h3>Aktualny stan floty w bazie danych</h3>
            <table>
                <thead>
                    <tr>
                        <th>Miniatura</th>
                        <th>Pojazd</th>
                        <th>Klasa</th>
                        <th>Cena/doba</th>
                        <th>Status</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($samochody) > 0): ?>
                        <?php foreach ($samochody as $auto): ?>
                            <tr id="auto-row-<?= $auto['id'] ?>">
                                <td>
                                    <img src="zdjecia/miniaturki/<?= htmlspecialchars($auto['zdjecie']) ?>" alt="Miniatura" width="60">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($auto['marka'] . ' ' . $auto['model']) ?></strong><br>
                                    <small style="color:#64748b;">ID: <?= $auto['id'] ?> | Rok: <?= $auto['rok_produkcji'] ?></small>
                                </td>
                                <td><?= htmlspecialchars($auto['kategoria'] ?? 'Brak') ?></td>
                                <td><?= number_format($auto['cena_za_dobe'], 2, ',', ' ') ?> zł</td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="samochod_id" value="<?= $auto['id'] ?>">
                                        <select name="nowy_status_pojazdu" class="select-status-inline"  onchange="this.form.submit()">
                                            <option value="dostepny" <?= $auto['status'] === 'dostepny' ? 'selected' : '' ?> style="color: #10b981; font-weight: bold;">Dostępny</option>
                                            <option value="wypozyczony" <?= $auto['status'] === 'wypozyczony' ? 'selected' : '' ?> style="color: #eab308; font-weight: bold;">Wypożyczony</option>
                                            <option value="serwis" <?= $auto['status'] === 'serwis' ? 'selected' : '' ?> style="color: #ef4444; font-weight: bold;">W serwisie</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $auto['id'] ?>" class="btn btn-edit">Edytuj</a>
                                    <button data-id="<?= $auto['id'] ?>" class="btn btn-delete btn-ajax-delete-admin">Usuń</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Flota jest pusta.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="scripts/app.js"></script>
</body>
</html>