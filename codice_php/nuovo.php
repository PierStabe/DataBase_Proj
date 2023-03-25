<?php

require_once('pdo.php');

try {
    if (isset($_POST['upload'])) {

        if ($_FILES["image"]["error"] === 4) {
            echo 'no file';
        } else {
            $fileName = $_FILES["image"]["name"];
            $fileSize = $_FILES["image"]["size"];

            echo 'nome : ' . $fileName . 'grandezza:' . $fileSize;
        }

    }

} catch (PDOException $e) {
    echo ("[ERRORE] Dati sondaggio non estrapolati. Errore: " . $e->getMessage());
    exit();
}




// if (isset($_FILES['image'])) { // controlla se l'immagine è stata caricata
//     $file_name = $_FILES['image']['name']; // prende il nome del file dell'immagine
//     $file_size = $_FILES['image']['size']; // prende la dimensione del file dell'immagine
//     $file_tmp = $_FILES['image']['tmp_name']; // prende il percorso temporaneo del file dell'immagine
//     $file_type = $_FILES['image']['type']; // prende il tipo di file dell'immagine

//     // controlla se il file caricato è un'immagine
//     $valid_extensions = array('jpeg', 'jpg', 'png', 'gif');
//     $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
//     if (!in_array($file_extension, $valid_extensions)) {
//         echo "Errore: il file caricato non è un'immagine.";
//     }

//     // controlla se la dimensione del file è troppo grande
//     $max_size = 5 * 1024 * 1024; // 5MB
//     if ($file_size > $max_size) {
//         echo "Errore: il file caricato è troppo grande. La dimensione massima consentita è di 5MB.";
//     }


//     $upload_dir = 'immagini/'; // cartella di destinazione per l'immagine
//     $upload_file = $upload_dir . $file_name;
//     if (move_uploaded_file($file_tmp, $upload_file)) {
//         // Prepara l'immagine per l'inserimento nel database
//         $img_content = addslashes(file_get_contents($upload_file));
//         $img_size = filesize($upload_file);
//     }

//     echo 'nome : ' . $file_name . 'grandezza:' . $file_size . 'e' . $img_content;
// } else {
//     echo "Per favore, seleziona un'immagine da caricare.";
// }

?>