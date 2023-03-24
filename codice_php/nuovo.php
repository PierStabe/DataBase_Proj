<?php


try {

    if ($_FILES["image"]["error"] === 4) {
        echo 'no file';
    } else {
        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];

        echo 'nome : ' .$fileName. 'grandezza:' .$fileSize;
    }


} catch (PDOException $e) {
    echo ("[ERRORE] Dati sondaggio non estrapolati. Errore: " . $e->getMessage());
    exit();
}

?>