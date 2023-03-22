<?php

require_once('pdo.php');

// Creazione di un nuovo utente premium che ha sottoscritto l'abbonamento
if (isset($_POST["creaAbbonamento"])) {

    $email = $_POST['mail'];
    echo '$email';

    try {
        
        $nuovo_uPremium = $pdo->prepare("CALL creaUtentePremium('$email');");
        $nuovo_uPremium->execute();
       
    } catch (PDOException $e) {
       echo ("[ERRORE] Dati non estrapolati. Errore: " . $e->getMessage());
       exit();
    }

 } else {
    header("Location:form_homePageUser.php?error=Riempire tutti i campi per abbonarsi a utente Premium");
 }

 header("Location:form_login_user.php");

?>