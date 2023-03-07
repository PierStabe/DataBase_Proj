<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$testo = $_POST["testo"];
//$password = $_POST["password"];

//esistono i campi?
if (isset($_POST['testo'])) {

   //campi riempiti
      // Connessione al DB
      require_once('pdo.php');

      try {
         $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$testo', 0)";
         
         $pdo->exec($sql);
         header("Location: form_sondaggio.php");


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