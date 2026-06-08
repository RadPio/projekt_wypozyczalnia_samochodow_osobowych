<?php
    require("session.php");
    require("db.php");

    header('Content-Type: application/json');

    if (!isset($_SESSION['id'])) {
        echo json_encode(['success' => false, 'message' => 'Brak autoryzacji. Zaloguj się.']);
        exit();
    }

    $review_id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
    $user_id = intval($_SESSION['id']);
    $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;

    if ($review_id > 0) {
        try {
            $sql_check = "SELECT uzytkownik_id FROM opinie WHERE id = ?";
            $stmt_check = $pdo->prepare($sql_check);
            $stmt_check->execute([$review_id]);
            $review = $stmt_check->fetch(PDO::FETCH_ASSOC);

            if ($review) {
                if ($is_admin || intval($review['uzytkownik_id']) === $user_id) {
                    
                    $sql_delete = "DELETE FROM opinie WHERE id = ?";
                    $stmt_delete = $pdo->prepare($sql_delete);
                    
                    if ($stmt_delete->execute([$review_id])) {
                        echo json_encode(['success' => true, 'message' => 'Opinia została pomyślnie usunięta.']);
                        exit();
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Nie masz uprawnień do usunięcia tej opinii.']);
                    exit();
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Opinia nie istnieje.']);
                exit();
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Błąd bazy danych: ' . $e->getMessage()]);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Niepoprawny identyfikator opinii.']);
        exit();
    }
?>