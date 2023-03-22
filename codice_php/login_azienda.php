<?php

// Inizializziamo le variabili codice fiscale e password con i valori dati in input dall'utente nella schermata di login 
$codFiscale = $_POST["codFiscale"];
$password = $_POST["password"];
$hashed_password = md5($password);


// Verifichiamo l'esistenza dei valori dei campi codFiscale e password
if (isset($_POST['codFiscale']) && isset($_POST['password'])) {

   require_once('pdo.php'); // Connessione al DB

   try {

      if (is_numeric($codFiscale)) {
         // Chiamiamo la stored procedure per l'autenticazione dell'azienda. Restituisce una riga corrispondente all'azienda 
         // o una riga vuota se non esiste alcuna azienda con le credenziali passate
         $procedure = $pdo->prepare("CALL loginAzienda('$codFiscale','$hashed_password')");
         $procedure->execute();

         $azienda = $procedure->fetch();

         if ($azienda != null) {
            session_start();
            unset($_SESSION['loggedU']); // Disattiviamo la variabile che controlla l'accesso dell'utente nel caso non dovesse essere stato effettuato il logout
            unset($_SESSION['loggedAdmin']);
            unset($_SESSION['loggedPremium']);
            $_SESSION['loggedA'] = true;

            $_SESSION['codFiscale'] = $azienda['codFiscale'];
            $_SESSION['nome'] = $azienda['nome'];
            $_SESSION['sede'] = $azienda['sede'];
            $_SESSION['email'] = $azienda['email'];
            header("Location: form_homePageAzienda.php"); // L'Azienda viene indirizzata alla propria area homePage 
         } else { // Il risultato della stored procedure è una riga vuota, l'azienda non è registrato con le credenziali inserite
            header("Location:form_login_azienda.php?error=Codice fiscale o password errati");
            exit();
         }

      } else {
         header("Location:form_login_azienda.php?error=Codice fiscale o password errati");
      }

   } catch (PDOException $e) {
      echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
      exit();
   }
} else {
   header("Location: form_login_azienda.php");
   exit();
}

$pdo = null;
?>