<?php
    require("session.php");
    require("db.php");

    $car_id = intval($_GET['id']);
    $user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dodaj_opinie'])){
        if(!$user_id){
            $komunikat_opinia = "<p class='error'>Musisz się zalogować, aby dodać opinię.</p>";
        } else {
            $ocena = intval($_POST['ocena']);
            $komentarz = trim($_POST['komentarz']);

            if($ocena < 1 || $ocena > 5){
                $kompat_opinia = "<p class='error'>Wybierz poprawną ocenę (1-5).</p>";
            } elseif(empty($komentarz)){
                $komunikat_opinia = "<p class='error'>Wpisz treść opinii.</p>";
            } else {
                $insert_opinia_sql = "INSERT INTO opinie (uzytkownik_id, samochod_id, ocena, komentarz, data_dodania) VALUES (?, ?, ?, ?, NOW())";
                $insert_opinia_stmt = $pdo->prepare($insert_opinia_sql);
                $insert_opinia_stmt->execute([$user_id, $car_id, $ocena, $komentarz]);
                
                $komunikat_opinia = "<p class='success'>Dziękujemy! Twoja opinia została dodana.</p>";

                header("Location: szczegoly.php?id=" . $car_id);
                exit();
            }
        }
    }
?>