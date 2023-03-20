<?php

require_once('pdo.php');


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
      $domanda = "CALL InserisciDomanda('".$_POST["testoDomanda"][$i]."', ".$_POST["punteggioDomanda"][$i].")";
      $res = $pdo->prepare($domanda);
      $res->execute();


   // $row = $res-> fetch();
   // $row = $res->fetch();
   // $id->$row['id'];
   // $id2 -> lastInsertId();

   // session_start();
   // $_SESSION['id'] = $res;
   // header("Location: prove.php");

   // $chiusa = "CALL InserisciRispostaChiusa('" . $id . "')";
   // $res2 = $pdo->prepare($chiusa);
   // $res2->execute();




   // $sqlOpzione1 = "CALL InserisciOpzione('1','" .$id. "','" . $_POST["risposta1"][$i] . "')";
   // $pdo -> exec($sqlOpzione1);

   // $sqlOpzione2 = "CALL InserisciOpzione('2','" .$id. "','" . $_POST["risposta2"][$i] . "')";
   // $pdo -> exec($sqlOpzione2);

   // $sqlOpzione3 = "CALL InserisciOpzione('3','" .$id. "','" . $_POST["risposta3"][$i] . "')";
   // $pdo -> exec($sqlOpzione3);

   // $sqlOpzione4 = "CALL InserisciOpzione('4','" .$id. "','" . $_POST["risposta4"][$i] . "')";
   // $pdo -> exec($sqlOpzione4);


   }

   header("Location:form_sondaggio.php");


} catch (PDOException $e) {
   echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
   exit();
}




?>