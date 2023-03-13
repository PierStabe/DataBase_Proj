<?php

try {
   $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
   echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
   exit();
}




$testo = $_POST["testoDomanda"];

$tipoRisposta = $_POST["tipoRisposta"];




if (isset($_GET['delete'])) { //esistono i campi
   $sqlDelete = "DELETE FROM Domanda WHERE id = " . $_GET['delete'];

   $resDelete = $pdo->prepare($sqlDelete);
   $resDelete->execute();

   header("Location: form_sondaggio.php");
   exit();


} else if (isset($_POST['testoDomandaUpd']) &&  $tipoRisposta == 'chiusa') { //se vogliamo modificare i dati della domanda

   try {

      $id = $_POST['idDomanda'];

      $risposta1 = $_POST["risposta1Upd"];
      $risposta2 = $_POST["risposta2Upd"];
      $risposta3 = $_POST["risposta3Upd"];
      $risposta4 = $_POST["risposta4Upd"];

      $testoDomandaUpd = $_POST["testoDomandaUpd"];


      $sql = "UPDATE DOMANDA SET id='$id',testo='$testoDomandaUpd', punteggio=0 WHERE id='$id'";
      $res = $pdo->prepare($sql);
      $res->execute();


      $sqlOpzione1 = "UPDATE OPZIONE SET testo='$risposta1' WHERE idDomandaChiusa='$id' AND numero=1";
      $pdo->exec($sqlOpzione1);


      $sqlOpzione2 = "UPDATE OPZIONE SET testo='$risposta2' WHERE idDomandaChiusa='$id' AND numero=2";
      $pdo->exec($sqlOpzione2);

      
      $sqlOpzione3 = "UPDATE OPZIONE SET testo='$risposta3' WHERE idDomandaChiusa='$id' AND numero=3";
      $pdo->exec($sqlOpzione3);


      $sqlOpzione4 = "UPDATE OPZIONE SET testo='$risposta4' WHERE idDomandaChiusa='$id' AND numero=4";
      $pdo->exec($sqlOpzione4);



      header("Location: form_sondaggio.php");


   } catch (PDOException $e) {
      echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
      exit();
   }



} else if (isset($_POST['testoDomanda']) && $tipoRisposta == 'chiusa') { //aggiunta domanda chiusa

   $risposta1 = $_POST["risposta1"];
   $risposta2 = $_POST["risposta2"];
   $risposta3 = $_POST["risposta3"];
   $risposta4 = $_POST["risposta4"];

   $testoDomanda = $_POST["testoDomanda"];

   // Connessione al DB
   try {

      //insert domanda nell'apposita tabella
      $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$testoDomanda', 0)";

      $res = $pdo->prepare($sql);
      $res->execute();
      $id = $pdo->lastInsertId(); //riprendo l'id dell'ultimo insert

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

} 

else if (isset($_POST['testoDomandaUpd']) &&  $tipoRisposta == 'aperta') { //se vogliamo modificare i dati della domanda di domanda aperta

   try {

      $id = $_POST['idDomanda'];

      $testoDomandaUpd = $_POST["testoDomandaUpd"];

      $sql = "UPDATE DOMANDA SET id='$id' ,testo='$testoDomandaUpd', punteggio=0 WHERE id='$id'";
      $res = $pdo->prepare($sql);
      $res->execute();


      header("Location: form_sondaggio.php");


   } catch (PDOException $e) {
      echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
      exit();
   }



}

else if (isset($_POST['testoDomanda']) && $tipoRisposta == 'aperta') {  //se vogliamo aggiungere una domanda aperta
   // Connessione al DB
   try {

      //insert domanda nell'apposita tabella
      $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$testo', 0)";

      $res = $pdo->prepare($sql);
      $res->execute();
      $id = $pdo->lastInsertId(); //riprendo l'id dell'ultimo insert

      //insert della domoanda nella tabella "chiusa"
      $sqlDomandaChiusa = "INSERT INTO APERTA(idDomandaAperta, maxCaratteriRisposta) VALUES ('$id', 300)";
      $pdo->exec($sqlDomandaChiusa);


      header("Location: form_sondaggio.php");


   } catch (PDOException $e) {
      echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
      exit();
   }

} else if (isset($_POST['testoDomanda'])) {

   $risposta1 = $_POST["risposta1"];
   $risposta2 = $_POST["risposta2"];
   $risposta3 = $_POST["risposta3"];
   $risposta4 = $_POST["risposta4"];

   // Connessione al DB
   try {

      //insert domanda nell'apposita tabella
      $sql = "INSERT INTO DOMANDA(testo, punteggio) VALUES ('$testo', 0)";

      $res = $pdo->prepare($sql);
      $res->execute();
      $id = $pdo->lastInsertId(); //riprendo l'id dell'ultimo insert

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