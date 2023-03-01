<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$email = $_POST["email"];
$password = $_POST["password"];

//esistono i campi?
if (isset($_POST['email']) && isset($_POST['password'])) {

   //campi riempiti
      // Connessione al DB
      try {
         $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      } 
      catch (PDOException $e) {
         echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
         exit();
      }

      //contiamo quanti utenti hanno il dato username e la data password


      /*
      AGGIUNGERE TABELLA ?????????????????????
      */

      try {
         $sql = "SELECT COUNT(*) AS counter FROM Login  WHERE Email = '$email' AND Password = '$password' ";

         $res = $pdo->prepare($sql);

         //finalmente possiamo eseguire la query $sql
         $res->execute();

      } catch (PDOException $e) {
         echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
         exit();
      }

      $row = $res->fetch(); //fetch()  mi restituisce il numero di righe 

      //se esiste solamente 1 utente, possiamo fare l'accesso
      if ($row['counter'] == 1) {
         session_start();
         $_SESSION['authorized'] = 1;
         $_SESSION['email'] = $email;
         header("Location: pagewelcome.php"); //header mi manda ad una pagina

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