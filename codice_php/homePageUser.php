<?php

require_once('pdo.php');
session_start();


// Gestione INTERESSI selezionati dal checkbox
if (isset($_POST["confermaInteressiBtn"])) { // Controllo che il btn di conferma interessi sia stato premuto

   $mail = $_POST['mail'];
   try {
      for ($i = 0; $i < count($_POST['dominioSelezionato']); $i++) {
         $interessi = $pdo->prepare("CALL inserisciInteresse('$mail', '" . $_POST['dominioSelezionato'][$i] . "');");
         $interessi->execute();
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   // Reindirizzamento alla homePage in base al tipo utente
   if (isset($_SESSION['loggedAdmin'])) {
      header("Location:form_homePageAdmin.php");
   } else if (isset($_SESSION['loggedPremium'])) {
      header("Location:form_homePagePremium.php");
   } else {
      header("Location:form_homePageUser.php");
   }
}



// Gestione INTERESSI eliminati dal checkbox
if (isset($_POST["eliminaInteressiBtn"])) { // Controllo che il btn di eliminazione interessi sia stato premuto

   $mail = $_POST['mail'];
   try {
      for ($i = 0; $i < count($_POST['interesseSelezionato']); $i++) {
         $interessi = $pdo->prepare("CALL eliminaInteresse('$mail', '" . $_POST['interesseSelezionato'][$i] . "')");
         $interessi->execute();
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   // Reindirizzamento alla homePage in base al tipo utente
   if (isset($_SESSION['loggedAdmin'])) {
      header("Location:form_homePageAdmin.php");
   } else if (isset($_SESSION['loggedPremium'])) {
      header("Location:form_homePagePremium.php");
   } else {
      header("Location:form_homePageUser.php");
   }
}



// Gestione ABBONAMENTO: Creazione di un nuovo utente premium che ha sottoscritto l'abbonamento
if (isset($_POST["creaAbbonamento"])) { // Controllo che il btn di creazione abbonamento sia stato premuto

   $mail = $_POST['mail'];
   try {
      $nuovo_uPremium = $pdo->prepare("CALL creaUtentePremium('$mail');");
      $nuovo_uPremium->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }
   header("Location:form_login_user.php");
}



// Gestione INVITI rifiutati
if (isset($_POST["rifiutaInvitoBtn"])) { // Controllo che il btn di rifiuto all'invito sia stato premuto

   $index = $_POST['codiceSondaggio'][$_POST['rifiutaInvitoBtn']];
   // Ottenere il codice dell'invito rifiutato
   $codiceInvito = $_POST['sondaggioRifiutato'][$index];

   $mail = $_SESSION['email'];

   try {
      $eliminaInvito = $pdo->prepare("CALL eliminaInvito('$mail',$codiceInvito)");
      $eliminaInvito->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   //Reindirizzamento alla homePage in base al tipo utente
   if (isset($_SESSION['loggedAdmin'])) {
      header("Location:form_homePageAdmin.php");
   } else if (isset($_SESSION['loggedPremium'])) {
      header("Location:form_homePagePremium.php");
   } else {
      header("Location:form_homePageUser.php");
   }
}



// Gestione CREAZIONE NUOVO DOMINIO per l'utente Admin
if (isset($_POST["creaDominio"])) { // Controllo che il btn di creazione del dominio sia stato premuto

   $nuovoDominio = $_POST['dominio'];
   $descrizione = $_POST['descrizione'];

   try {
      // Controllo che il dominio non esista già nella tabella (deve essere univoco)
      $sql_domini = $pdo->prepare("SELECT COUNT(*) AS 'counter' FROM DOMINIO WHERE parolaChiave = '$nuovoDominio'");
      $sql_domini->execute();
      $res_domini = $sql_domini->fetch();

      if ($res_domini['counter'] == 1) {
         header("Location:form_homePageAdmin.php?error=Dominio già esistente!");
         exit();
      } else {
         $procedure = $pdo->prepare("CALL inserisciDominioAdmin('$nuovoDominio', '$descrizione')");
         $procedure->execute();
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Query o Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   // Reindirizzamento alla homePage admin
   header("Location:form_homePageAdmin.php");
}
