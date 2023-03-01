<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$username = $_POST["username"];
$password = $_POST["password"];

//esistono i campi?
if (isset($_POST['username']) && isset($_POST['password'])) {


   /********  DA METTERE ??  ********/
   //se la label username è vuoto --> errore
   if (empty($username)) {
      header("Location:form_login.php?error=Username richiesto");
   } 
   else if (empty($password)) { //label password empty
      header("Location:form_login.php?error=Password richiesta");
   } 
   else { //campi riempiti
      // Connessione al DB
      try {
         $pdo = new PDO('mysql:host=localhost;dbname=prog', 'root', 'root');
         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      } 
      catch (PDOException $e) {
         echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
         exit();
      }

      //contiamo quanti utenti hanno il dato username e la data password
      try {
         $sql = "SELECT COUNT(*) AS counter FROM Utente_Accesso  WHERE Username = '$username' AND Password = '$password' ";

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
         $_SESSION['name'] = $username;
         header("Location: pageMain.php"); //header mi manda ad una pagina

      } else {  //il counter è 0 o >1 --> errore
         header("Location:form_login.php?error=Username o password sbagliati");
         exit();
      }
   }


} else {
   header("Location: form_login.php");
   exit();
}


$pdo = null;

?>