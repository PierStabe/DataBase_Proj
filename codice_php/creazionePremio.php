<?php

require_once('pdo.php'); // Connessione al DB
session_start();

if (isset($_POST["creaPremio"])) { // Controllo che il btn di creazione del premio sia stato premuto

    // Controllo che il nome del premio (univoco) non sia presente nel DB
    $nomePremio = $_POST["nomePremio"];
    $sql_counter = $pdo->prepare("SELECT COUNT(*) AS 'counter' FROM PREMIO WHERE nome = '$nomePremio'");
    $sql_counter->execute();
    $nrPremi = $sql_counter->fetch();

    // Il nome del premio inserito è presente nel DB, NON può essere aggiunto
    if ($nrPremi['counter'] == 1) {
        header("Location:form_creazionePremio.php?error=Nome del Premio già esistente!");
        exit();
    }

    // Il nome del premio inserito non è presente nel DB, può essere aggiunto
    else {
        echo 'ok';
    }



    // echo $_FILES["foto"]["name"];
    // L'immagine non è presente
    // if ($_FILES["foto"]["error"] === 4) {
    //     $premio = $pdo->prepare("CALL inserisciPremio('" . $_POST["nomePremio"] . "' , '" . $_POST["descrizione"] . "', NULL,  " . $_POST["punti"] . ", '" . $_SESSION["email"] . "'");
    //     $premio->execute();
    // }
    // L'immagine è presente
    // else {
    //     $nomeFile = $_FILES["foto"]["name"];
    //     $grandezzaFile = $_FILES["foto"]["size"];
    //     $nomeTmp = $_FILES["foto"]["tmp_name"];

    //     $estensioni = ['jpg', 'jpeg', 'png'];
    //     $estesioneFoto = explode('.', $nomeFile);
    //     $estesioneFoto = strtolower(end($estesioneFoto));
    //     if (!in_array($estesioneFoto, $estensioni)) {
    //         echo
    //         "<script> alert('Estensione foto non valida'); </script>";
    //     } else if ($grandezzaFile > 1000000) {
    //         echo
    //         "<script> alert('Grandezza della foto troppo grande'); </script>";
    //     } else {
    //         $foto = uniqid();
    //         $foto .= '.' . $estesioneFoto;

    //         move_uploaded_file($nomeTmp, '../foto/' . $foto);

    //         $premio = $pdo->prepare("CALL inserisciPremio('" . $_POST["nomePremio"] . "' , '" . $_POST["descrizione"] . "', '" . $foto . "',  " . $_POST["punti"] . ", '" . $_SESSION["email"] . "'");
    //         $premio->execute();
    //     }
    // }
    // Reindirizzamento alla homePage admin
    // header("Location:form_homePageAdmin.php");
}
