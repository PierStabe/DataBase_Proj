<?php

// require_once('pdo.php');
try {
   $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
   echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
   exit();
}

// try {

// $testo = $_POST['testoDomanda'][0];
// $punteggio = $_POST['punteggioDomanda'][0];

// $domanda = "CALL InserisciDomanda('".$_POST["testoDomanda"][$i]."', ".$_POST["punteggioDomanda"][$i].")";
// $res = $pdo->prepare($domanda);
// $res->execute();


// session_start();
// $_SESSION['testo'] = $testo;
// $_SESSION['punteggio'] = $punteggio;
// header("Location:prove.php");

// } catch (PDOException $e) {
//    echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
//    exit();
// }

try {

   for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {

      // session_start();
      // $_SESSION['testo'][$i] = $;
      // header("Location:prove.php");


      //Inserimento dentro la store procedure della domanda
      $domanda = $pdo->prepare("CALL InserisciDomanda('" . $_POST["testoDomanda"][$i] . "', '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
      $domanda->execute();

      //prendo l'ultimo id tramite l'output della store procedure
      $row = $pdo->query("SELECT @lastId AS lastId")->fetch(PDO::FETCH_ASSOC);
      $lastId = $row['lastId'];



      if ($_POST['tipoRisposta'][$i] == 'chiusa') {

         //Inserimento dentro tabella CHIUSA della domanda
         $chiusa = $pdo->prepare("CALL InserisciRispostaChiusa('" . $lastId . "')");
         $chiusa->execute();


         $opz1 = $pdo->prepare("CALL InserisciOpzione(1,'" . $lastId . "','" . $_POST["opzione1"][$i] . "');");
         $opz1->execute();

         $opz2 = $pdo->prepare("CALL InserisciOpzione(2,'" . $lastId . "','" . $_POST["opzione2"][$i] . "');");
         $opz2->execute();

         $opz3 = $pdo->prepare("CALL InserisciOpzione(3,'" . $lastId . "','" . $_POST["opzione3"][$i] . "');");
         $opz3->execute();

         $opz4 = $pdo->prepare("CALL InserisciOpzione(4,'" . $lastId . "','" . $_POST["opzione4"][$i] . "');");
         $opz4->execute();

      }else{
         $aperta = $pdo->prepare("CALL InserisciRispostaAperta('" . $lastId . "')");
         $aperta->execute();
      }

   }

   header("Location:form_sondaggio.php");


} catch (PDOException $e) {
   echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
   exit();
}




?>