<?php
    require("session.php");

    if($_SESSION["is_admin"] != 1){
        echo "Brak uprawnień. Ta strona jest dostępna tylko dla administratora.";

        header("Refresh: 3; URL=index.php");

        exit;
    }
?>