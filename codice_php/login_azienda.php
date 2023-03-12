<?php

// Inizializziamo le variabili codice fiscale e password con i valori dati in input dall'utente nella schermata di login 
$codFiscale = $_POST["codFiscale"];
$password = $_POST["password"];


// Verifichiamo l'esistenza dei valori dei campi codFiscale e password
if (isset($_POST['codFiscale']) && isset($_POST['password'])) {

   require_once('pdo.php'); // Connessione al DB

   // Verifichiamo esistenza dell'azienda registrata contando se esiste l'occorrenza di "codFiscale" nella tabella LOGIN_AZIENDA
   try {
      $sql = "SELECT COUNT(*) AS counter FROM LOGIN_AZIENDA  WHERE codFiscale = '$codFiscale'";
      $res = $pdo->prepare($sql);
      $res->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
      exit();
   }

   $row = $res->fetch(); // Restituisce il numero di righe e lo salvo nella variabile row

   // Se esiste 1 azienda con il codFiscale inserito, possiamo verificare la password
   if ($row['counter'] == 1) {

      try {
         $sqlpw = "SELECT * FROM LOGIN_AZIENDA  WHERE codFiscale = '$codFiscale'";
         $result = $pdo->prepare($sqlpw);
         $result->execute();
      } catch (PDOException $e) {
         echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
         exit();
      }

      $azienda = $result->fetch(); // Restituisce la riga di LOGIN corrispondente all'azienda

      if (password_verify($password, $azienda['password'])) { // Successo decriptaggio pw: La password inserita dall'utente è corretta

         session_start();
         $_SESSION['logged'] = true;

         // Ho trovato la corrispondenza nella tabella di LOGIN. L'azienda è quindi registrata e può avere accesso al sistema.
         try {
            $sql4 = "SELECT * FROM AZIENDA, LOGIN_AZIENDA  WHERE AZIENDA.codFiscale = '$codFiscale' AND AZIENDA.codFiscale = LOGIN_AZIENDA.codFiscale";
            $aziendaData = $pdo->prepare($sql4);
            $aziendaData->execute();

            $aziendaDati = $aziendaData->fetch();

            $_SESSION['codFiscale'] = $aziendaDati['codFiscale'];
            $_SESSION['nome'] = $aziendaDati['nome'];
            $_SESSION['sede'] = $aziendaDati['sede'];
            $_SESSION['email'] = $aziendaDati['email'];
            header("Location: form_homePageAzienda.php"); // L'Azienda viene indirizzata alla propria area homePage 

         } catch (PDOException $e) {
            echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
            exit();
         }

      } else { // Decriptaggio pw fallito: La password inserita dall'utente NON è corretta
         header("Location:form_login_azienda.php?error=La password inserita non è corretta");
         exit();
      }

   } else {  // Il counter è 0 = la mail inserita non è registrata nel DB
      header("Location:form_login_azienda.php?error=Il codice fiscale inserito non è corretto");
      exit();
   }

} else {
   header("Location: form_login_azienda.php");
   exit();
}

$pdo = null;

?>