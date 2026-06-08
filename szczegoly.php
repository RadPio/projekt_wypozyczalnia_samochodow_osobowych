<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    require("db.php");

    if(!isset($_GET['id']) || empty($_GET['id'])){
        header("Location: index.php");
        exit();
    }

    $car_id = intval($_GET['id']);
    $user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;

    $sql = "SELECT s.*, k.nazwa AS kategoria
            FROM samochody s, kategorie k
            WHERE s.kategoria_id = k.id AND s.id =?";
    $stmt = $pdo -> prepare($sql);
    $stmt -> execute([$car_id]);
    $auto = $stmt -> fetch(PDO::FETCH_ASSOC);

    if(!$auto){
        die("Niestety, nie znaleziono takiego samochodu w naszej flocie.");
    }

    $czy_polubione = false;
    if(isset($_SESSION['id'])){
        $sql_fav = "SELECT 1 FROM ulubione WHERE uzytkownik_id = ? AND samochod_id = ?";
        $stmt_fav = $pdo -> prepare($sql_fav);
        $stmt_fav -> execute([$_SESSION['id'], $car_id]);
        if($stmt_fav -> fetch()){
            $czy_polubione = true;
        }
    }

    $komunikat = "";
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wynajmij'])){
        if(!$user_id){
            $komunikat = "<p class='error'>Musisz się zalogować, aby wynająć samochód!</p>";
        }else{
            $data_od = $_POST['data_od'];
            $data_do = $_POST['data_do'];

            if(empty($data_od) || empty($data_do)){
                $komunikat = "<p class='error'>Proszę uzupełnić obie daty.</p>";
            }elseif(strtotime($data_od) > strtotime($data_do)){
                $komunikat = "<p class='error'>Data rozpoczęcia nie może być późniejsza niż data zakończenia.</p>";
            }elseif(strtotime($data_od) < strtotime(date('Y-m-d'))){
                $komunikat = "<p class='error'>Nie można rezerwować wstecz.</p>";
            }else{
                $check_sql = "SELECT COUNT(*) FROM wypozyczenia
                              WHERE samochod_id = ?
                              AND ((data_od <= ? AND data_do >= ?) OR (data_od <= ? AND data_do >= ?))";
                $check_sql = $pdo -> prepare($check_sql);
                $check_sql -> execute([$car_id, $data_do, $data_od, $data_od, $data_do]);

                if($check_sql -> fetchColumn() > 0){
                    $komunikat = "<p class='error'>Przepraszamy, ten samochód jest już zarezerwowanyw w wybranym terminie.</p>";
                }else{
                    $insert_sql = "INSERT INTO wypozyczenia (uzytkownik_id, samochod_id, data_od, data_do) VALUES (?, ?, ?, ?)";
                    $insert_stmt = $pdo -> prepare($insert_sql);
                    $insert_stmt -> execute([$user_id, $car_id, $data_od, $data_do]);

                    $komunikat = "<p class='success'>Rezerwacja została złożona pomyślnie! Oczekuj na akceptacje administratora.</p>";
                }
            }
        }
    }

    $komunikat_opinia = '';
    $opinie_sql = "SELECT o.id, o.uzytkownik_id, o.ocena, o.komentarz, o.data_dodania, d.imie, u.login
                   FROM opinie o
                   JOIN uzytkownicy u ON o.uzytkownik_id = u.id
                   LEFT JOIN dane_uzytkownikow d ON o.uzytkownik_id = d.uzytkownik_id
                   WHERE o.samochod_id = ?
                   ORDER BY o.data_dodania DESC";
    $opinie_stmt = $pdo -> prepare($opinie_sql);
    $opinie_stmt -> execute([$car_id]);
    $opinie = $opinie_stmt -> fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($auto['marka'] . ' ' . $auto['model']) ?> - Szczegóły</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php require("header.php"); ?>
    <header>
        <h1>Szczegóły pojazdu</h1>
    </header>
    <main>
        <hr>
        <div class="details-container">
            <div class="details-poster">
                <?php if($auto["zdjecie"]): ?>
                    <img src="zdjecia/<?= htmlspecialchars($auto['zdjecie']) ?>" alt="Zdjęcie auta">
                <?php else: ?>
                    <img src="zdjecia/brak-zdjecia.png" alt="Brak zdjęcia">
                <?php endif; ?>

                <?php if(isset($_SESSION['id'])): ?>
                    <div class="favourite-wrapper">
                        <button class="btn-favourite <?= $czy_polubione ? 'active' : '' ?>" id="btn-fav-toggle" data-id="<?= $auto['id'] ?>" title="Dodaj/Usuń z ulubionych">
                            <?= $czy_polubione ? '&#9829;' : '&#9825;' ?>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="details-content">
                <h2 class="details-title"><?= htmlspecialchars($auto['marka'] . ' ' . $auto['model']) ?></h2>
                
                <div class="details-meta">
                    <p><strong>Rok produkcji:</strong> <?= htmlspecialchars($auto['rok_produkcji']) ?></p>
                    
                    <p><strong>Kategoria:</strong> 
                        <a href="index.php?id_kategorii=<?= $auto['kategoria_id']; ?>" class="category-badge">
                            <?= htmlspecialchars($auto['kategoria']) ?>
                        </a>
                    </p>
                    
                    <p><strong>Cena za dobę:</strong> <span><?= htmlspecialchars($auto['cena_za_dobe']) ?> zł/doba</span></p>
                    <p><strong>Status dostępności:</strong> <span><?= htmlspecialchars($auto['status']) ?></span></p>
                </div>

                <div class="booking-box">
                    <h3>Zarezerwuj ten samochód</h3>
                    <?= $komunikat ?>
                    
                    <form method="POST" action="szczegoly.php?id=<?= $auto['id'] ?>">
                        <div>
                            <label>Data rozpoczęcia:</label>
                            <input type="date" name="data_od" min="<?= date('Y-m-d') ?>">
                        </div>
                        <div>
                            <label>Data zakończenia:</label>
                            <input type="date" name="data_do" min="<?= date('Y-m-d') ?>">
                        </div>
                        <button type="submit" name="wynajmij" class="btn btn-primary">Zgłoś rezerwację</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="reviews-section">
            <hr>
            <div class="add-review-box">
                <h3>Dodaj swoją opinię</h3>
                <?= $komunikat_opinia ?>
                
                <?php if(isset($_SESSION['id'])): ?>
                    <form method="POST" action="insert_opinion.php?id=<?= $auto['id'] ?>">
                        <div class="form-group">
                            <label for="ocena">Twoja ocena:</label>
                            <select name="ocena" id="ocena" required>
                                <option value="5">★★★★★ (5/5)</option>
                                <option value="4">★★★★☆ (4/5)</option>
                                <option value="3">★★★☆☆ (3/5)</option>
                                <option value="2">★★☆☆☆ (2/5)</option>
                                <option value="1">★☆☆☆☆ (1/5)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="komentarz">Komentarz:</label>
                            <textarea name="komentarz" id="komentarz" rows="4" required placeholder="Napisz co myślisz o tym aucie..."></textarea>
                        </div>
                        <button type="submit" name="dodaj_opinie" class="btn btn-secondary">Wyślij opinię</button>
                    </form>
                <?php else: ?>
                    <p class="notice">Musisz się <a href="login.php">zalogować</a>, aby móc dodać opinię o tym pojędzie.</p>
                <?php endif; ?>
            </div>
            <hr>
            <h3>Opinie użytkowników (<?= count($opinie) ?>)</h3>
            
            <?php if(count($opinie) > 0): ?>
                <div class="reviews-list">
                    <?php foreach($opinie as $opinia): ?>
                        <div class="review-card" id="review-card-<?= $opinia['id'] ?>">
                            <div>
                                <strong><?= !empty($opinia['imie']) ? htmlspecialchars($opinia['imie']) : htmlspecialchars($opinia['login']) ?></strong>
                                <span><?= $opinia['data_dodania'] ?></span>
                            </div>
                            <div>
                                <?= str_repeat('★', $opinia['ocena']) . str_repeat('☆', 5 - $opinia['ocena']) ?>
                            </div>
                            <p><?= htmlspecialchars($opinia['komentarz']) ?></p>
                            <?php if((isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) || (isset($_SESSION['id']) && $_SESSION['id'] == $opinia['uzytkownik_id'])):  ?>
                                <button data-id="<?= $opinia['id'] ?>" class="btn-ajax-delete-review">
                                    Usuń
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Ten pojazd nie posiada jeszcze żadnych opinii. Bądź pierwszym, który go oceni po zakończonym najmie!</p>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="scripts/app.js"></script>
</body>
</html>