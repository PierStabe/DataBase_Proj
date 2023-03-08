<?php

try {
   $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
   echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
   exit();
}


$testo = $_POST["testo"];

$risposta1 = $_POST["risposta1"];
$risposta2 = $_POST["risposta2"];
$risposta3 = $_POST["risposta3"];
$risposta4 = $_POST["risposta4"];


//esistono i campi?
if (isset($_GET['delete'])) {
   $sqlDelete = "DELETE FROM Domanda WHERE id = " . $_GET['delete'];

   $resDelete = $pdo->prepare($sqlDelete);
   $resDelete->execute();

   header("Location: form_sondaggio.php");
   exit();


} else if (
   isset($_POST['testo'])) {
   // Connessione al DB
   try {
      
      //insert domanda nell'apposita tabella
      $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$testo', 0)";
      
      $res = $pdo->prepare($sql);
      $res->execute();
      $id = $pdo->lastInsertId();    //riprendo l'id dell'ultimo insert

      //insert della domoanda nella tabella "chiusa"
      $sqlDomandaChiusa = "INSERT INTO CHIUSA(idDomandaChiusa) VALUES ('$id')";
      $pdo->exec($sqlDomandaChiusa);


      $sqlOpzione1 = "INSERT INTO OPZIONE(numero, idDomandaChiusa, testo) VALUES (1, '$id', '$risposta1')";
      $pdo->exec($sqlOpzione1);
      
      $sqlOpzione2 = "INSERT INTO OPZIONE(numero, idDomandaChiusa, testo) VALUES (2, '$id', '$risposta2')";
      $pdo->exec($sqlOpzione2);
      
      $sqlOpzione3 = "INSERT INTO OPZIONE(numero, idDomandaChiusa, testo) VALUES (3, '$id', '$risposta3')";
      $pdo->exec($sqlOpzione3);
      
      $sqlOpzione4 = "INSERT INTO OPZIONE(numero, idDomandaChiusa, testo) VALUES (4, '$id', '$risposta4')";
      $pdo->exec($sqlOpzione4);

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