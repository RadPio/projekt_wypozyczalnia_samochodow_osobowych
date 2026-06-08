<?php
    require("session.php");
    require("db.php");

    $user_id = intval($_SESSION['id']);

    $sql = "SELECT w.id AS rezerwacja_id, w.data_od, w.data_do, w.status,
                   s.id AS samochod_id, s.marka, s.model, s.zdjecie, s.cena_za_dobe
            FROM wypozyczenia w
            JOIN samochody s ON w.samochod_id = s.id
            WHERE w.uzytkownik_id = ?
            ORDER BY w.data_od DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $rezerwacje = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moje Rezerwacje</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    
    <?php require("header.php"); ?>

    <main class="container" style="padding: 20px; max-width: 1200px; margin: 0 auto; min-height: 400px;">
        
        <div class="reservations-header">
            <h1>Moje Rezerwacje</h1>
            <p>Sprawdź aktualny status swoich zgłoszeń oraz historię wynajmu samochodów.</p>
        </div>

        <div class="reservations-list">
            <?php if (count($rezerwacje) > 0): ?>
                <?php foreach ($rezerwacje as $rez): 
                    $data_od = new DateTime($rez['data_od']);
                    $data_do = new DateTime($rez['data_do']);
                    $roznica = $data_od->diff($data_do);
                    $dni = $roznica->days;
                    if($dni == 0) $dni = 1; 

                    $cena_calkowita = $dni * floatval($rez['cena_za_dobe']);
                ?>
                    <div class="reservation-card">
                        <img src="zdjecia/miniaturki/<?= htmlspecialchars($rez['zdjecie']) ?>" alt="Samochód" class="reservation-img">
                        
                        <div class="reservation-info">
                            <h3>
                                <a href="szczegoly.php?id=<?= $rez['samochod_id'] ?>" style="color: inherit; text-decoration: none;">
                                    <?= htmlspecialchars($rez['marka'] . ' ' . $rez['model']) ?>
                                </a>
                            </h3>
                            <div class="reservation-dates">
                                🗓️ <strong>Okres:</strong> <?= htmlspecialchars($rez['data_od']) ?> do <?= htmlspecialchars($rez['data_do']) ?> (Dni: <?= $dni ?>)
                            </div>
                            <div class="reservation-price">
                                💰 <strong>Koszt:</strong> <?= number_format($cena_calkowita, 2, ',', ' ') ?> zł
                            </div>
                        </div>

                        <div>
                            <span class="status-badge status-<?= $rez['status'] ?>">
                                <?= ucfirst($rez['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>Nie złożyłeś jeszcze żadnego wniosku o rezerwację samochodu.</p>
                    <p style="margin-top: 15px; font-size: 0.95rem;">
                        <a href="index.php" style="color: #3b82f6; text-decoration: underline; font-weight: bold;">Przeglądaj naszą flotę</a> i wybierz auto idealne dla siebie!
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; Radosław Piotrowski | Wypożyczalnia samochodów osobowych</p>
    </footer>

</body>
</html>