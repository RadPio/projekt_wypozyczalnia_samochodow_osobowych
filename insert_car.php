<?php
    require("admin_guard.php");
    require("db.php");

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $marka = trim($_POST['marka']);
        $model = trim($_POST['model']);
        $rok_produkcji = intval($_POST['rok_produkcji']);
        $cena_za_dobe = floatval($_POST['cena_za_dobe']);
        $kategoria_id = intval($_POST['kategoria_id']);
        $status = $_POST['status'];
        $nazwa_pliku = "default.jpg";

        if(isset($_FILES['zdjecie']) && $_FILES['zdjecie']['error'] === 0){
            $original_name = $_FILES['zdjecie']['name'];
            $fileExtension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            $nazwa_pliku = md5(time().$original_name) . '.' . $fileExtension;

            $dir_oryginalne = "zdjecia/";
            $dir_miniaturki = "zdjecia/miniaturki/";

            if(!is_dir($dir_oryginalne)) mkdir($dir_oryginalne, 0777, true);
            if(!is_dir($dir_miniaturki)) mkdir($dir_miniaturki, 0777, true);

            $sciezka_docelowa = $dir_oryginalne . $nazwa_pliku;
            $sciezka_thumbs = $dir_miniaturki . $nazwa_pliku;

            if(move_uploaded_file($_FILES['zdjecie']['tmp_name'], $sciezka_docelowa)){
                stworz_miniaturke($sciezka_docelowa, $sciezka_thumbs, 300);
            }else{
                $blad = "<p class='error'>Błąd: Nie udało się zapisać pliku graficznego na serwerze.</p>";
            }
        }
        if(empty($blad)){
            $sql = "INSERT INTO samochody (marka, model, rok_produkcji, cena_za_dobe, zdjecie, status, kategoria_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo -> prepare($sql);
            if($stmt -> execute([$marka, $model, $rok_produkcji, $cena_za_dobe, $nazwa_pliku, $status, $kategoria_id])){
                $_SESSION['komunikat'] = "<p class='success'>Samochód został pomyślnie dodany do floty!</p>";
            }else{
                $_SESSION['komunikat'] = "<p class='error'>Wystąpił błąd podczas dodawania pojadu do bazy danych.</p>";
            }
        }else{
            $_SESSION['komunikat'] = $blad;
        }

        header("Location: panel_admina.php");
        exit;
    }

    function stworz_miniaturke($zrodlo, $cel, $docelowa_szerokosc){
        $info = getimagesize($zrodlo);
        if(!$info) return false;

        $szerokosc = $info[0];
        $wysokosc = $info[1];
        $typ = $info[2];

        if($typ === IMAGETYPE_JPEG){
            $obraz_zrodlowy = imagecreatefromjpeg($zrodlo);
        }elseif($typ === IMAGETYPE_PNG){
            $obraz_zrodlowy = imagecreatefrompng($zrodlo);
        }elseif($typ === IMAGETYPE_WEBP){
            $obraz_zrodlowy = imagecreatefromwebp($zrodlo);
        }else{
            return false;
        }

        $proporcja = $wysokosc / $szerokosc;
        $docelowa_wysokosc = round($docelowa_szerokosc * $proporcja);

        $miniatura = imagecreatetruecolor($docelowa_szerokosc, $docelowa_wysokosc);

        if($typ === IMAGETYPE_PNG || $typ === IMAGETYPE_WEBP){
            imagealphablending($miniatura, false);
            imagesavealpha($miniatura, true);
        }

        imagecopyresampled($miniatura, $obraz_zrodlowy, 0, 0, 0, 0, $docelowa_szerokosc, $docelowa_wysokosc, $szerokosc, $wysokosc);

        if($typ === IMAGETYPE_JPEG){
            imagejpeg($miniatura, $cel, 85);
        }elseif($typ === IMAGETYPE_PNG){
            imagepng($miniatura, $cel, 6);
        }elseif($typ === IMAGETYPE_WEBP){
            imagewebp($miniatura, $cel, 80);
        }

        imagedestroy($obraz_zrodlowy);
        imagedestroy($miniatura);
        return true;
    }
?>