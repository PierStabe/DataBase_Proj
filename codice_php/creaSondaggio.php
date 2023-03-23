<?php
session_start();
require_once('pdo.php');

// if($_SESSION['loggedPremium'] === true) {

// // echo 'premium : ' .$_SESSION['loggedPremium'];
// // echo 'azienda : ' .$_SESSION['loggedA'];

// } else {
//    header("Location:prove.php");
// }

try {

   if (isset($_POST['titoloSondaggio'])) {
      // TODO richiamo stored procedure
   }


   if (isset($_POST['testoDomanda']) && isset($_POST['punteggioDomanda'])) {

      try {

         for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {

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

               //Inserimento delle varie risposte chiuse
               $opz1 = $pdo->prepare("CALL InserisciOpzione(1,'" . $lastId . "','" . $_POST["opzione1"][$i] . "');");
               $opz1->execute();

               $opz2 = $pdo->prepare("CALL InserisciOpzione(2,'" . $lastId . "','" . $_POST["opzione2"][$i] . "');");
               $opz2->execute();

               $opz3 = $pdo->prepare("CALL InserisciOpzione(3,'" . $lastId . "','" . $_POST["opzione3"][$i] . "');");
               $opz3->execute();

               $opz4 = $pdo->prepare("CALL InserisciOpzione(4,'" . $lastId . "','" . $_POST["opzione4"][$i] . "');");
               $opz4->execute();

            } else {
               //Inserimento dentro la tabella APERTA della domanda
               $aperta = $pdo->prepare("CALL InserisciRispostaAperta('" . $lastId . "');"); //TODO mettere un input type="number" maxCaratteri
               $aperta->execute();
            }
         }



      } catch (PDOException $e) {
         echo ("[ERRORE] Dati sondaggio non estrapolati. Errore: " . $e->getMessage());
         exit();
      }

   } else {
      header("Location:form_sondaggio.php?error=Campi sondaggio obbligati");
   }


   try {

      if (isset($_SESSION['loggedPremium']) === true) {

         //INVITO DA SONDAGGIO PREMIUM
         if (isset($_POST['utenteInvitato'])) {

            try {
               for ($i = 0; $i < count($_POST['utenteInvitato']); $i++) {

                  $inviti = $pdo->prepare("CALL InserisciInvito('" . $_POST['utenteInvitato'][$i] . "', 1);");
                  $inviti->execute();

               }
            } catch (PDOException $e) {
               echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
               exit();
            }

         } else {
            header("Location:form_sondaggio.php");
         }

      } else {

         $dominio = $_POST['parolaChiaveDominio'];

         try {
            $emailInteressati = $pdo->prepare("SELECT emailUtente FROM INTERESSE WHERE parolaChiaveDominio = ".$dominio.");");
            $emailInteressati->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $array = [];
         $i = 0;
         while ($emailI = $emailInteressati->fetch()) {
            $array[$i] = $emailI['emailUtente'];
            $i++;
         }



         // It returns array of random keys
         $keys = array_rand($array, $_POST['maxUtenti']);
         $emailsRandom = array_rand($arrayEmail, $_POST['maxUtenti']);

         // Display the array element
         echo $arr[$keys[0]] . " " . $arr[$keys[1]];



         try {
            for ($i = 0; $i < $_POST['maxUtenti']; $i++) {

               $inviti = $pdo->prepare("CALL InserisciInvito('" . $_POST['utenteInvitato'][$i] . "', 1);");
               $inviti->execute();

            }
         } catch (PDOException $e) {
            echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
            exit();
         }


         //header("Location:prove.php");
      }

   } catch (PDOException $e) {
      echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
      exit();
   }


} catch (PDOException $e) {
   echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
   exit();
}


?>