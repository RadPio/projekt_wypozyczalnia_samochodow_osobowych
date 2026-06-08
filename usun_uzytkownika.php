<?php
    require("admin_guard.php");
    require("db.php");

    header('Content-Type: application/json');

    $id_uzytkownika = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
    $aktualny_admin = intval($_SESSION['id']);

    if ($id_uzytkownika > 0) {
        if ($id_uzytkownika === $aktualny_admin) {
            echo json_encode(['success' => false, 'message' => 'Błąd: Nie możesz usunąć swojego własnego konta administratora!']);
            exit();
        }

        try {
            $pdo->beginTransaction();

            $sql_opinie = "DELETE FROM opinie WHERE uzytkownik_id = ?";
            $stmt_opinie = $pdo->prepare($sql_opinie);
            $stmt_opinie->execute([$id_uzytkownika]);

            $sql_ulubione = "DELETE FROM ulubione WHERE uzytkownik_id = ?";
            $stmt_ulubione = $pdo->prepare($sql_ulubione);
            $stmt_ulubione->execute([$id_uzytkownika]);

            $sql_dane = "DELETE FROM dane_uzytkownikow WHERE uzytkownik_id = ?";
            $stmt_dane = $pdo->prepare($sql_dane);
            $stmt_dane->execute([$id_uzytkownika]);

            $sql_user = "DELETE FROM uzytkownicy WHERE id = ?";
            $stmt_user = $pdo->prepare($sql_user);
            $stmt_user->execute([$id_uzytkownika]);

            $pdo->commit();

            echo json_encode(['success' => true, 'message' => 'Użytkownik oraz jego powiązane dane zostali trwale usunięci.']);
            exit();

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => 'Błąd bazy danych podczas usuwania: ' . $e->getMessage()]);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Niepoprawny identyfikator użytkownika.']);
        exit();
    }
?>