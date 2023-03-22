<?php

require_once('pdo.php');

// Creazione di un nuovo utente premium che ha sottoscritto l'abbonamento
if (isset($_POST["creaAbbonamento"])) {

    $mail = $_POST['mail'];

    try {
        $nuovo_uPremium = $pdo->prepare("CALL creaUtentePremium('$mail');");
        $nuovo_uPremium->execute();
    } 
    catch (PDOException $e) {
       echo ("[ERRORE] Dati non estrapolati. Errore: " . $e->getMessage());
       exit();
    }
    header("Location:form_login_user.php");

 } else {
    header("Location:form_homePageUser.php?error=Riempire tutti i campi per abbonarsi a utente Premium");
 }
