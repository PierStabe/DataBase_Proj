<?php

require_once('pdo.php');
session_start();
$manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
$bulk = new MongoDB\Driver\BulkWrite;
$timestamp = date('Y-m-d H:i:s');
$fineAbb = date('Y-m-d', strtotime('+1 year'));

// Gestione INTERESSI selezionati dal checkbox
if (isset($_POST["confermaInteressiBtn"])) { // Controllo che il btn di conferma interessi sia stato premuto

   $mail = $_POST['mail'];
   try {
      if ($_POST['dominioSelezionato'] != null) {
         for ($i = 0; $i < count($_POST['dominioSelezionato']); $i++) {
            $interessi = $pdo->prepare("CALL inserisciInteresse('$mail', '" . htmlspecialchars($_POST['dominioSelezionato'][$i]) . "');");
            $interessi->execute();


            $logInteresse = [
               'timestamp' => $timestamp,
               'database' => 'ProgettoBasi',
               'tabella' => 'Interesse',
               'operazione' => 'insert',
               'data' => [
                  'Email utente' => $mail,
                  'Dominio di interesse' => $_POST['dominioSelezionato'][$i]
               ]
            ];

            $bulk->insert($logInteresse);
         }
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
      if ($_POST['interesseSelezionato'] != null) {
         for ($i = 0; $i < count($_POST['interesseSelezionato']); $i++) {
            $interessi = $pdo->prepare("CALL eliminaInteresse('$mail', '" . htmlspecialchars($_POST['interesseSelezionato'][$i]) . "')");
            $interessi->execute();

            $logEliminaInteresse = [
               'timestamp' => $timestamp,
               'database' => 'ProgettoBasi',
               'tabella' => 'Interesse',
               'operazione' => 'delete',
               'data' => [
                  'Email utente' => $mail,
                  'Dominio' => $_POST['interesseSelezionato'][$i]
               ]
            ];

            $bulk->insert($logEliminaInteresse);
         }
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

      $logPremium = [
         'timestamp' => $timestamp,
         'database' => 'ProgettoBasi',
         'tabella' => 'Premium',
         'operazione' => 'insert',
         'data' => [
            'Email utente premium' => $mail,
            'Data inizio abbonamento' => $timestamp,
            'Data fine abbonamento' => $fineAbb,
            'Costo abbonamento' => '50$',
            'Numero sondaggi creati' => 0
         ]
      ];

      $bulk->insert($logPremium);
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


      $logRiufiutaInvito = [
         'timestamp' => $timestamp,
         'database' => 'ProgettoBasi',
         'tabella' => 'Invito',
         'operazione' => 'delete',
         'data' => [
            'Email utente' => $mail,
            'Codice sondaggio' => $_POST['codiceSondaggio']
         ]
      ];

      $bulk->insert($logRiufiutaInvito);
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

   $nuovoDominio = htmlspecialchars($_POST['dominio']);
   $descrizione = htmlspecialchars($_POST['descrizione']);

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

         $logDominio = [
            'timestamp' => $timestamp,
            'database' => 'ProgettoBasi',
            'tabella' => 'Dominio',
            'operazione' => 'insert',
            'data' => [
               'Nome domino' => $nuovoDominio,
               'Descrizione' => $descrizione
            ]
         ];

         $bulk->insert($logDominio);
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Query o Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   $manager->executeBulkWrite('progettoBasi.Log', $bulk);

   // Reindirizzamento alla homePage admin
   header("Location:form_homePageAdmin.php");
}



// Gestione Mi Piace a un sondaggio --> form_sondaggiPartecipati.php
if (isset($_POST["likeBtn"])) { // Controllo che il btn di like sia stato premuto

   $codiceSondaggio = $_POST['likeBtn'];
   $mail = $_SESSION['email'];

   echo $codiceSondaggio;

   try {
      $procedure = $pdo->prepare("CALL valutaSondaggio($codiceSondaggio, '$mail', 0)");
      $procedure->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Query o Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   // Reindirizzamento alla page dei sondaggi a cui l'utente ha partecipato
   header("Location:form_sondaggiPartecipati.php");
}



// Gestione Mi Piace a un sondaggio --> form_sondaggiPartecipati.php
if (isset($_POST["dislikeBtn"])) { // Controllo che il btn di dislike sia stato premuto

   $codiceSondaggio = $_POST['dislikeBtn'];
   $mail = $_SESSION['email'];

   echo $codiceSondaggio;

   try {
      $procedure = $pdo->prepare("CALL valutaSondaggio($codiceSondaggio, '$mail', 1)");
      $procedure->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Query o Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   // Reindirizzamento alla page dei sondaggi a cui l'utente ha partecipato
   header("Location:form_sondaggiPartecipati.php");
}