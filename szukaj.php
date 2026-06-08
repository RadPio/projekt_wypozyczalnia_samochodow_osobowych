<?php
    require("db.php");

    if (!isset($_GET['fraza']) || empty(trim($_GET['fraza']))) {
        exit();
    }

    $fraza = trim($_GET['fraza']);
    $id_kategorii = isset($_GET['id_kategorii']) ? intval($_GET['id_kategorii']) : 0;

    $sql = "SELECT s.id, s.marka, s.model, s.rok_produkcji, s.cena_za_dobe, k.nazwa AS kategoria
            FROM samochody s
            JOIN kategorie k ON s.kategoria_id = k.id
            WHERE (s.marka LIKE ? OR s.model LIKE ?)";

    $params = ["%" . $fraza . "%", "%" . $fraza . "%"];

    if ($id_kategorii > 0) {
        $sql .= " AND s.kategoria_id = ?";
        $params[] = $id_kategorii;
    }

    $sql .= " ORDER BY s.marka ASC, s.model ASC LIMIT 5"; 

    $stmt = $pdo -> prepare($sql);
    $stmt -> execute($params);
    $wyniki = $stmt -> fetchAll(PDO::FETCH_ASSOC);

    if (count($wyniki) > 0) {
        echo '<ul class="live-search-results-list" style="list-style: none; margin: 0; padding: 0;">';
        foreach ($wyniki as $auto) {
            $link = "szczegoly.php?id=" . $auto['id'];
            $text = htmlspecialchars($auto['marka'] . ' ' . $auto['model'] . ' (' . $auto['rok_produkcji'] . ') - ' . $auto['cena_za_dobe'] . ' zł/doba');
            
            echo '<li style="padding: 10px; border-bottom: 1px solid #e2e8f0;">';
            echo '<a href="' . $link . '" style="text-decoration: none; color: #1e293b; display: block; font-weight: bold;">' . $text . '</a>';
            echo '<small style="color: #64748b;">Kategoria: ' . htmlspecialchars($auto['kategoria']) . '</small>';
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p style="padding: 10px; margin: 0; color: #64748b;">Brak wyników spełniających kryteria...</p>';
    }
?>