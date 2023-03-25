<?php

// Inizializziamo le variabili username e password con i valori dati in input dall'utente nella schermata di login 
$email = $_POST["email"];
$password = $_POST["password"];
$hashed_password = md5($password);


// Verifichiamo l'esistenza dei valori dei campi email e password
if (isset($_POST['email']) && isset($_POST['password'])) {

   require_once('pdo.php'); // Connessione al DB

   try {
      // Chiamiamo la stored procedure per l'autenticazione dell'utente. Restituisce una riga corrispondente all'utente 
      // o una riga vuota se non esiste alcun utente con le credenziali passate
      $procedure = $pdo->prepare("CALL loginUtente('$email','$hashed_password')");
      $procedure->execute();

      $user = $procedure->fetch();

      if ($user != null) {
         session_start();
         unset($_SESSION['loggedA']); // Disattiviamo la variabile che controlla l'accesso dell'azienda nel caso non dovesse essere stato effettuato il logout
         $_SESSION['loggedU'] = true;

         // Caso 1: Utente Admin
         if ($user['tipoAccesso'] == "admin") {
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['cognome'] = $user['cognome'];
            $_SESSION['email'] = $user['emailAmministratore'];
            $_SESSION['totaleBonus'] = $user['totaleBonus'];
            unset($_SESSION['loggedPremium']);
            $_SESSION['loggedAdmin'] = true;
            header("Location: form_homePageAdmin.php"); // L'utente viene indirizzato alla propria area homePage di utente Amministratore
         }

         // Caso 2: Utente Premium
         else if ($user['tipoAccesso'] == "premium") {
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['cognome'] = $user['cognome'];
            $_SESSION['email'] = $user['emailPremium'];
            $_SESSION['totaleBonus'] = $user['totaleBonus'];
            $_SESSION['dataInizioAbbonamento'] = $user['dataInizioAbbonamento'];
            $_SESSION['dataFineAbbonamento'] = $user['dataFineAbbonamento'];
            $_SESSION['numSondaggi'] = $user['numSondaggi'];
            unset($_SESSION['loggedAdmin']);
            $_SESSION['loggedPremium'] = true;
            header("Location: form_homePagePremium.php"); // L'utente viene indirizzato alla propria area homePage di utente Premium
         }

         // Caso 3: Utente Basico ($user['tipoAccesso'] == "user")
         else {
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['cognome'] = $user['cognome'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['totaleBonus'] = $user['totaleBonus'];
            unset($_SESSION['loggedAdmin']);
            unset($_SESSION['loggedPremium']);
            header("Location: form_homePageUser.php"); // L'utente viene indirizzato alla propria area homePage di utente Basico
         }
      } else { // Il risultato della stored procedure è una riga vuota, l'utente non è registrato con le credenziali inserite
         header("Location:form_login_user.php?error=Email o password errati");
         exit();
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
      exit();
   }
} else {
   header("Location: form_login_user.php");
   exit();
}

$pdo = null;
?>