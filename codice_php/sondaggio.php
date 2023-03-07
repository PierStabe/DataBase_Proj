<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$domanda = $_POST["domanda"];
//$password = $_POST["password"];

//esistono i campi?
if (isset($_POST['domanda'])) {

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

      try {
         $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$domanda', 0)";

         $pdo->exec($sql);
         header("Location: prova.php");


      } catch (PDOException $e) {
         echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
         exit();
      }   
   
} else {
   header("Location: form_sondaggio.php");
   exit();
}


$pdo = null;

?>