<?php
    require("session.php");
    require("db.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Brak autoryzacji. Zaloguj się.']);
        exit();
    }

    if (!isset($_POST['samochod_id']) || empty($_POST['samochod_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Błędny identyfikator pojazdu.']);
        exit();
    }

    $uzytkownik_id = intval($_SESSION['id']);
    $samochod_id = intval($_POST['samochod_id']);

    $sql_check = "SELECT 1 FROM ulubione WHERE uzytkownik_id = ? AND samochod_id = ?";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([$uzytkownik_id, $samochod_id]);

    if ($stmt_check->fetch()) {
        $sql_delete = "DELETE FROM ulubione WHERE uzytkownik_id = ? AND samochod_id = ?";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([$uzytkownik_id, $samochod_id]);
        
        echo json_encode(['status' => 'removed']);
    } else {
        $sql_insert = "INSERT INTO ulubione (uzytkownik_id, samochod_id) VALUES (?, ?)";
        $stmt_insert = $pdo->prepare($sql_insert);
        $stmt_insert->execute([$uzytkownik_id, $samochod_id]);
        
        echo json_encode(['status' => 'added']);
    }
    exit();
?>