<?php

require_once('pdo.php');

// Gestione INTERESSI selezionati dal checkbox
if (isset($_POST["confermaInteressiBtn"])) { // Controllo che il btn di conferma interessi sia stato premuto
   
   $mail = $_POST['mail'];
   try {
      for ($i = 0; $i < count($_POST['dominioSelezionato']); $i++) {
         $interessi = $pdo->prepare("CALL InserisciInteresse('$mail', '" . $_POST['dominioSelezionato'][$i] . "');"); 
         $interessi->execute();
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Dati non estrapolati. Errore: " . $e->getMessage());
      exit();
   }

   // TODO guarda il tipoUtente per il reindirizzamento alla pagina
   header("Location:form_homePageUser.php");
}




// Gestione ABBONAMENTO: Creazione di un nuovo utente premium che ha sottoscritto l'abbonamento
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

 } 
 


?>