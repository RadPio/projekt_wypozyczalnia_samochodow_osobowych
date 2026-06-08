<?php
    require("admin_guard.php");
    require("db.php");

    header('Content-Type: application/json');

    $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

    if ($id > 0) {
        try {
            $sql_foto = "SELECT zdjecie FROM samochody WHERE id = ?";
            $stmt_foto = $pdo->prepare($sql_foto);
            $stmt_foto->execute([$id]);
            $auto = $stmt_foto->fetch();

            if ($auto) {
                $nazwa_pliku = $auto['zdjecie'];

                $pdo->beginTransaction();

                $sql_opinie = "DELETE FROM opinie WHERE samochod_id = ?";
                $stmt_opinie = $pdo->prepare($sql_opinie);
                $stmt_opinie->execute([$id]);

                $sql_ulubione = "DELETE FROM ulubione WHERE samochod_id = ?";
                $stmt_ulubione = $pdo->prepare($sql_ulubione);
                $stmt_ulubione->execute([$id]);

                $sql_wypozyczenia = "DELETE FROM wypozyczenia WHERE samochod_id = ?";
                $stmt_wypozyczenia = $pdo->prepare($sql_wypozyczenia);
                $stmt_wypozyczenia = $pdo->prepare($sql_wypozyczenia);
                $stmt_wypozyczenia->execute([$id]);

                $sql_auto = "DELETE FROM samochody WHERE id = ?";
                $stmt_auto = $pdo->prepare($sql_auto);
                $stmt_auto->execute([$id]);

                $pdo->commit();

                if ($nazwa_pliku && $nazwa_pliku !== 'default.jpg') {
                    $sciezka_oryginal = "zdjecia/" . $nazwa_pliku;
                    $sciezka_thumb = "zdjecia/miniaturki/" . $nazwa_pliku;

                    if (file_exists($sciezka_oryginal)) {
                        unlink($sciezka_oryginal);
                    }
                    if (file_exists($sciezka_thumb)) {
                        unlink($sciezka_thumb);
                    }
                }

                echo json_encode(['success' => true]);
                exit();
            } else {
                echo json_encode(['success' => false, 'message' => 'Nie znaleziono samochodu o podanym ID.']);
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => 'Błąd bazy danych: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Niepoprawny identyfikator pojazdu.']);
    }
?>