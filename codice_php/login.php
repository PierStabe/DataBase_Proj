<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$email = $_POST["email"];
$password = $_POST["password"];

//esistono i campi?
if (isset($_POST['email']) && isset($_POST['password'])) {

   //campi riempiti
      // Connessione al DB
      require_once('pdo.php');

      //Verifichiamo l'esistenza dell'utente registrato contando se esiste un nuomero di occorrenze di "email" e "pw" =1 nella tabella LOGIN
      try {
         $sql = "SELECT COUNT(*) AS counter FROM Login  WHERE Email = '$email' AND Password = '$password' ";
         $res = $pdo->prepare($sql);
         $res->execute();
      } catch (PDOException $e) {
         echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
         exit();
      }

      $row = $res->fetch(); //Restituisce il numero di righe e lo salvo nella variabile row

      //Se esiste solamente 1 utente con le credenziali inserite, possiamo fare l'accesso
      if ($row['counter'] == 1) {
         session_start();
         $_SESSION['authorized'] = 1;

         //Ho trovato la corrispondenza, ora prelevo i dati e li passo alla schermata di home page
         try {
            $sql = "SELECT * FROM Utente, Login  WHERE Utente.email = Login.email";
            $data = $pdo->prepare($sql);
            $data->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $userData = $data->fetch();

         $_SESSION['nome'] = $userData['nome'];
         $_SESSION['cognome'] = $userData['cognome'];
         $_SESSION['email'] = $userData['email'];
         $_SESSION['totaleBonus'] = $userData['totaleBonus'];
         header("Location: form_homePageUser.php"); //header mi manda ad una pagina

      } else {  //il counter è 0 o >1 --> errore
         header("Location:form_login.php?error=Username o password sbagliati");
         exit();
      }
   
   
} else {
   header("Location: form_login.php");
   exit();
}


$pdo = null;

?>