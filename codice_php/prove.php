<?php

session_start();
require_once('pdo.php');

if (isset($_POST['titoloSondaggio'])) {
   // TODO richiamo stored procedure per creare la struttura del sondaggio

   try {
      $count = $pdo->prepare("SELECT COUNT(*) AS contatore FROM DOMINIO WHERE parolaChiave = '" . $_POST['dominio'] . "'");
      $count->execute();

      $row = $count->fetch();
   } catch (PDOException $e) {
      echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   if ($row['contatore'] == 0) {
      $domanda = $pdo->prepare("CALL inserisciDominio('" . $_POST["dominio"] . "', '" . $_POST["descrizione"] . "');");
      $domanda->execute();
   }

}

for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {
   echo $_FILES["foto"]["error"][$i];
   echo $_FILES["foto"]["name"][$i];
}

echo 'ok';
?>