<?php

// Inizializziamo le variabili username e password con i valori dati in input dall'utente nella schermata di login (form_login)
$email = $_POST["email"];
$password = $_POST["password"];

// Verifichiamo l'esistenza dei valori dei campi email e password
if (isset($_POST['email']) && isset($_POST['password'])) {

      require_once('pdo.php'); // Connessione al DB

      // Verifichiamo esistenza dell'utente registrato contando se esiste un numero di occorrenze di "email" e "pw" = 1 nella tabella LOGIN
      try {
         $sql = "SELECT COUNT(*) AS counter FROM Login  WHERE Email = '$email' AND Password = '$password'";
         $res = $pdo->prepare($sql);
         $res->execute();
      } catch (PDOException $e) {
         echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
         exit();
      }

      $row = $res->fetch(); // Restituisce il numero di righe e lo salvo nella variabile row

      // Se esiste solamente 1 utente con le credenziali inserite, possiamo fare l'accesso
      if ($row['counter'] == 1) {
         session_start();
         $_SESSION['authorized'] = 1;



         // Ho trovato la corrispondenza nella tabella di LOGIN. L'utente è quindi registrato e può avere accesso al sistema.
         // Ora verifico il tipo di Utente (Normale, Admin, Premium) per prelevare i relativi dati (diversi in base al tipo di utente)
         // e caricare la sua homePage

         
         // Caso 1: Utente Admin
         try {
            $sql1 = "SELECT * FROM Amministratore, Login, Utente  WHERE emailAmministratore = Login.email AND emailAmministratore = Utente.email";
            $userData1 = $pdo->prepare($sql1);
            $userData1->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $userDataAdmin = $userData1->fetch();

         $_SESSION['nome'] = $userDataAdmin['nome'];
         $_SESSION['cognome'] = $userDataAdmin['cognome'];
         $_SESSION['emailAmministratore'] = $userDataAdmin['emailAmministratore'];
         $_SESSION['totaleBonus'] = $userDataAdmin['totaleBonus'];
         header("Location: form_homePageAdmin.php"); // L'utente viene indirizzato alla propria area homePage di utente Amministratore


         // Caso 2: Utente Premium
         try {
            $sql2 = "SELECT * FROM Premium, Login, Utente  WHERE emailPremium = Login.email AND emailPremium = Utente.email";
            $userData2 = $pdo->prepare($sql2);
            $userData2->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $userDataPremium = $userData2->fetch();

         $_SESSION['nome'] = $userDataPremium['nome'];
         $_SESSION['cognome'] = $userDataPremium['cognome'];
         $_SESSION['emailPremium'] = $userDataPremium['emailPremium'];
         $_SESSION['totaleBonus'] = $userDataPremium['totaleBonus'];
         $_SESSION['dataInizioAbbonamento'] = $userDataPremium['dataInizioAbbonamento'];
         $_SESSION['dataFineAbbonamento'] = $userDataPremium['dataFineAbbonamento'];
         $_SESSION['numSondaggi'] = $userDataPremium['numSondaggi'];

         header("Location: form_homePagePremium.php"); // L'utente viene indirizzato alla propria area homePage di utente Premium


         // Caso 3: Utente Basico
         try {
            $sql3 = "SELECT * FROM Utente, Login  WHERE Utente.email = Login.email";
            $userData3 = $pdo->prepare($sql3);
            $userData3->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $userDataBasic = $userData3->fetch();

         $_SESSION['nome'] = $userDataBasic['nome'];
         $_SESSION['cognome'] = $userDataBasic['cognome'];
         $_SESSION['email'] = $userDataBasic['email'];
         $_SESSION['totaleBonus'] = $userDataBasic['totaleBonus'];
         header("Location: form_homePageUser.php"); // L'utente viene indirizzato alla propria area homePage di utente Basico

      } else {  // Il counter è 0 o > 1 --> errore
         header("Location:form_login.php?error=Username o password sbagliati");
         exit();
      }
   
} else {
   header("Location: form_login.php");
   exit();
}

$pdo = null;
?>