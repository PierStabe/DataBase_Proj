<?php

// Inizializziamo le variabili username e password con i valori dati in input dall'utente nella schermata di login (form_login)
$email = $_POST["email"];
$password = $_POST["password"];


// Verifichiamo l'esistenza dei valori dei campi email e password
if (isset($_POST['email']) && isset($_POST['password'])) {

   require_once('pdo.php'); // Connessione al DB

   // Verifichiamo esistenza dell'utente registrato contando se esiste l'occorrenza di "email" nella tabella LOGIN
   try {
      $sql = "SELECT COUNT(*) AS counter FROM Login  WHERE Email = '$email'";
      $res = $pdo->prepare($sql);
      $res->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
      exit();
   }

   $row = $res->fetch(); // Restituisce il numero di righe e lo salvo nella variabile row

   // Se esiste 1 utente con la mail inserita, possiamo verificare la password
   if ($row['counter'] == 1) {

      try {
         $sqlpw = "SELECT * FROM Login  WHERE Email = '$email'";
         $result = $pdo->prepare($sqlpw);
         $result->execute();
      } catch (PDOException $e) {
         echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
         exit();
      }

      $user = $result->fetch(); // Restituisce la riga di LOGIN corrispondente all'utente

      if (password_verify($password, $user['password'])) { // Successo decriptaggio pw: La password inserita dall'utente è corretta

         session_start();
         $_SESSION['logged'] = true;

         // Ho trovato la corrispondenza nella tabella di LOGIN. L'utente è quindi registrato e può avere accesso al sistema.
         // Ora verifico il tipo di Utente (Normale, Admin, Premium) o Azienda per prelevare i relativi dati 
         // (diversi in base al tipo di utente) e caricare la sua homePage

         // Caso 1: Utente Admin
         if ($user['tipoAccesso'] == "admin") {
            try {
               $sql1 = "SELECT * FROM Amministratore, Login, Utente  WHERE emailAmministratore = '$email' AND emailAmministratore = Utente.email AND Utente.email = Login.email";
               $userData1 = $pdo->prepare($sql1);
               $userData1->execute();

               $userDataAdmin = $userData1->fetch();

               $_SESSION['nome'] = $userDataAdmin['nome'];
               $_SESSION['cognome'] = $userDataAdmin['cognome'];
               $_SESSION['emailAmministratore'] = $userDataAdmin['emailAmministratore'];
               $_SESSION['totaleBonus'] = $userDataAdmin['totaleBonus'];
               header("Location: form_homePageAdmin.php"); // L'utente viene indirizzato alla propria area homePage di utente Amministratore

            } catch (PDOException $e) {
               echo ("[ERRORE] Dati admin non estrapolati. Errore: " . $e->getMessage());
               exit();
            }
         }


         // Caso 2: Utente Premium
         else if ($user['tipoAccesso'] == "premium") {
            try {
               $sql2 = "SELECT * FROM Premium, Login, Utente  WHERE emailPremium = '$email' AND emailPremium = Utente.email AND Utente.email = Login.email";
               $userData2 = $pdo->prepare($sql2);
               $userData2->execute();

               $userDataPremium = $userData2->fetch();

               $_SESSION['nome'] = $userDataPremium['nome'];
               $_SESSION['cognome'] = $userDataPremium['cognome'];
               $_SESSION['emailPremium'] = $userDataPremium['emailPremium'];
               $_SESSION['totaleBonus'] = $userDataPremium['totaleBonus'];
               $_SESSION['dataInizioAbbonamento'] = $userDataPremium['dataInizioAbbonamento'];
               $_SESSION['dataFineAbbonamento'] = $userDataPremium['dataFineAbbonamento'];
               $_SESSION['numSondaggi'] = $userDataPremium['numSondaggi'];

               header("Location: form_homePagePremium.php"); // L'utente viene indirizzato alla propria area homePage di utente Premium

            } catch (PDOException $e) {
               echo ("[ERRORE] Dati premium non estrapolati. Errore: " . $e->getMessage());
               exit();
            }
         }


         // Caso 3: Utente Basico
         else if ($user['tipoAccesso'] == "user") {
            try {
               $sql3 = "SELECT * FROM Utente, Login  WHERE Utente.email = '$email' AND Utente.email = Login.email";
               $userData3 = $pdo->prepare($sql3);
               $userData3->execute();

               $userDataBasic = $userData3->fetch();

               $_SESSION['nome'] = $userDataBasic['nome'];
               $_SESSION['cognome'] = $userDataBasic['cognome'];
               $_SESSION['email'] = $userDataBasic['email'];
               $_SESSION['totaleBonus'] = $userDataBasic['totaleBonus'];
               header("Location: form_homePageUser.php"); // L'utente viene indirizzato alla propria area homePage di utente Basico

            } catch (PDOException $e) {
               echo ("[ERRORE] Dati utente non estrapolati. Errore: " . $e->getMessage());
               exit();
            }
         }


         // // Caso 4: Azienda TODO
         // else { // $user['tipoAccesso'] == "azienda"
         //    try {
         //       $sql4 = "SELECT * FROM Azienda, Login  WHERE Azienda.email = '$email' AND Azienda.email = Login.email";
         //       $aziendaData4 = $pdo->prepare($sql4);
         //       $aziendaData4->execute();

         //       $aziendaData = $aziendaData4->fetch();

         //       $_SESSION['codFiscale'] = $aziendaData['codFiscale'];
         //       $_SESSION['nome'] = $aziendaData['nome'];
         //       $_SESSION['sede'] = $aziendaData['sede'];
         //       $_SESSION['email'] = $aziendaData['email'];
         //       header("Location: form_homePageAzienda.php"); // L'Azienda viene indirizzata alla propria area homePage 

         //    } catch (PDOException $e) {
         //       echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
         //       exit();
         //    }
         // }

      } else { // Decriptaggio pw fallito: La password inserita dall'utente NON è corretta
         header("Location:form_login.php?error=La password inserita non è corretta");
         exit();
      }
   } else {  // Il counter è 0 = la mail inserita non è registrata nel DB
      header("Location:form_login.php?error=L'email inserita non è corretta");
      exit();
   }
} else {
   header("Location: form_login.php");
   exit();
}

$pdo = null;

?>