<?php
    require("session.php");
    require("db.php");

    $user_id = intval($_SESSION['id']);

    $sql = "SELECT s.id, s.marka, s.model, s.rok_produkcji, s.cena_za_dobe, s.zdjecie, s.status, k.nazwa AS kategoria
            FROM samochody s
            JOIN kategorie k ON s.kategoria_id = k.id
            JOIN ulubione u ON u.samochod_id = s.id
            WHERE u.uzytkownik_id = ?
            ORDER BY s.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $samochody = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moje Ulubione Samochody</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php require("header.php"); ?>
    <header>
        <h1>Twoje Ulubione Pojazdy</h1>
    </header>
    <main class="container">
        <hr>
        <div class="movies-grid">
            <?php if(count($samochody) > 0): ?>
                <?php foreach($samochody as $auto): ?>
                    <div class="movie-card">
                        <div class="card-poster">
                            <?php if($auto["zdjecie"]): ?>
                                <img src="zdjecia/miniaturki/<?= htmlspecialchars($auto['zdjecie']) ?>" alt="Zdjęcie auta" width="100">
                            <?php else: ?>
                                <img src="zdjecia/brak-zdjecia.png" alt="Brak zdjęcia">
                            <?php endif; ?>

                            <?php if(isset($_SESSION['id'])): ?>
                                <?php 
                                    $sql_fav_check = "SELECT 1 FROM ulubione WHERE uzytkownik_id = ? AND samochod_id = ?";
                                    $stmt_fav_check = $pdo -> prepare($sql_fav_check);
                                    $stmt_fav_check -> execute([$_SESSION['id'], $auto['id']]);
                                    
                                    $czy_polubione = (bool)$stmt_fav_check -> fetch();
                                ?>
                                <div class="favourite-wrapper">
                                    <button class="btn-fav-toggle <?= $czy_polubione ? 'active' : '' ?>" data-id="<?= $auto['id'] ?>" title="Dodaj/Usuń z ulubionych">
                                        <?= $czy_polubione ? '&#9829;' : '&#9825;' ?>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($auto['marka'] . ' ' . $auto['model']) ?></h3>
                            <div class="card-meta">
                                <span><strong>Rok: </strong><?= htmlspecialchars($auto['rok_produkcji']) ?></span>
                                <span><strong>Kategoria: </strong><?= htmlspecialchars($auto['kategoria']) ?></span>
                            </div>
                            <div class="card-cost">
                                Cena: <?= htmlspecialchars($auto['cena_za_dobe']) ?> zł/doba
                            </div>
                            <p class="card-status">Status: <?= htmlspecialchars($auto['status']) ?></p>
                        </div>
                        <div class="card-actions">
                            <a href="szczegoly.php?id=<?= $auto['id'] ?>" class="btn btn-primary">Szczegóły</a>
                            <?php if($_SESSION["is_admin"] == 1): ?>
                                <div class="admin-actions">
                                    <a href="edit.php?id=<?= $auto['id'] ?>" class="btn btn-edit">Edytuj</a>
                                    <a href="delete.php?id=<?= $auto['id'] ?>" class="btn btn-delete" onclick="return confirm('Czy na pewno chcesz usunąć ten samochód z floty?')">Usuń</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-results">Brak samochodów spełniających kryteria</p>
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