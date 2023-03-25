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


   if (isset($_POST['testoDomanda']) && isset($_POST['punteggioDomanda'])) {

      try {
         for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {

            // Inserimento dentro la store procedure della domanda
            // Caso in cui il sondaggio è inserito da utente metto il parametro creatore della procedure = 0
            if (isset($_SESSION['loggedPremium'])) {

               if ($_FILES["foto"]["error"][$i] === 4) { //SE NON è PRESENTE L'IMMAGINE
                  $domanda = $pdo->prepare("CALL InserisciDomanda('" . $_POST["testoDomanda"][$i] . "', '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                  $domanda->execute();
                  // Prendo l'ultimo id tramite l'output della store procedure
                  $row = $pdo->query("SELECT @lastId AS lastId")->fetch(PDO::FETCH_ASSOC);
                  $lastIdDom = $row['lastId'];
                  $domandaUser = $pdo->prepare("call InserisciDomandaUtente('" . $_SESSION['emailPremium'] . "', $lastIdDom)");
                  $domandaUser->execute();
               } else { //SE è PRESENTE L'IMMAGINE
                  $nomeFile = $_FILES["foto"]["name"][$i];
                  $grandezzaFile = $_FILES["foto"]["size"][$i];
                  $nomeTmp = $_FILES["foto"]["tmp_name"][$i];

                  $estensioni = ['jpg', 'jpeg', 'png'];
                  $estesioneFoto = explode('.', $nomeFile);
                  $estesioneFoto = strtolower(end($estesioneFoto));
                  if (!in_array($estesioneFoto, $estensioni)) {
                     echo
                        "<script> alert('Estensione foto non valida'); </script>";

                  } else if ($grandezzaFile > 1000000) {
                     echo
                        "<script> alert('Grandezza della foto troppo grande'); </script>";

                  } else {
                     $foto = uniqid();
                     $foto .= '.' . $estesioneFoto;

                     move_uploaded_file($nomeTmp, '../foto/' . $foto);

                     $domanda = $pdo->prepare("CALL InserisciDomandaFoto('" . $_POST["testoDomanda"][$i] . "','" . $foto . "','" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                     $domanda->execute();
                     // Prendo l'ultimo id tramite l'output della store procedure
                     $row = $pdo->query("SELECT @lastId AS lastId")->fetch(PDO::FETCH_ASSOC);
                     $lastIdDom = $row['lastId'];
                     $domandaUser = $pdo->prepare("call InserisciDomandaUtente('" . $_SESSION['emailPremium'] . "', $lastIdDom)");
                     $domandaUser->execute();
                  }
               }


            } else { // Caso in cui il sondaggio è inserito da azienda metto il parametro creatore della procedure = 1
               $domanda = $pdo->prepare("CALL InserisciDomanda('" . $_POST["testoDomanda"][$i] . "', '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
               $domanda->execute();
               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch(PDO::FETCH_ASSOC);
               $lastIdDom = $row['lastId'];
               $domandaAzienda = $pdo->prepare("call InserisciDomandaAzienda('" . $_SESSION['codFiscale'] . "', $lastIdDom)");
               $domandaAzienda->execute();
            }

            // Prendo l'ultimo id tramite l'output della store procedure
            $row = $pdo->query("SELECT @lastId AS lastId")->fetch(PDO::FETCH_ASSOC);
            $lastId = $row['lastId'];


            if ($_POST['tipoRisposta'][$i] === 'chiusa') {

               // Inserimento dentro tabella CHIUSA della domanda
               $chiusa = $pdo->prepare("CALL InserisciRispostaChiusa('" . $lastId . "')");
               $chiusa->execute();

               // Inserimento delle varie opzioni alla domanda chiusa
               $opz1 = $pdo->prepare("CALL InserisciOpzione(1,'" . $lastId . "','" . $_POST["opzione1"][$i] . "');");
               $opz1->execute();

               $opz2 = $pdo->prepare("CALL InserisciOpzione(2,'" . $lastId . "','" . $_POST["opzione2"][$i] . "');");
               $opz2->execute();

               $opz3 = $pdo->prepare("CALL InserisciOpzione(3,'" . $lastId . "','" . $_POST["opzione3"][$i] . "');");
               $opz3->execute();

               $opz4 = $pdo->prepare("CALL InserisciOpzione(4,'" . $lastId . "','" . $_POST["opzione4"][$i] . "');");
               $opz4->execute();
            } else {
               // Inserimento dentro la tabella APERTA della domanda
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


   // Creato il sondaggio, se il creatore era un utente, questo viene reindirizzato alla sua homepage 
   if (isset($_SESSION['loggedPremium'])) {
      header("Location:form_homePagePremium.php");
   }
   // Altrimenti alla homepage dell'azienda
   else {
      header("Location:form_homePageAzienda.php");
   }



   // INSERIMENTO DEGLI INIVITI
   try {

      // Invito mandato da un utente premium
      if (isset($_SESSION['loggedPremium']) === true) {

         try {
            for ($i = 0; $i < count($_POST['utenteInvitato']); $i++) {

               $inviti = $pdo->prepare("CALL InserisciInvito('" . $_POST['utenteInvitato'][$i] . "', 1);"); // TODO il codice sondaggio è da modificare, non è = 1 (ultimo parametro della stored procedure)
               $inviti->execute();
            }
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }
      }

      // Invito mandato da una azienda
      else {

         try {
            $emailInteressati = $pdo->prepare("SELECT emailUtente FROM INTERESSE WHERE parolaChiaveDominio = '" . $_POST['parolaChiaveDominio'] . "'");
            $emailInteressati->execute();
         } catch (PDOException $e) {
            echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
            exit();
         }

         $arrayEmail = [];
         $i = 0;
         while ($email = $emailInteressati->fetch()) {
            $arrayEmail[$i] = $email['emailUtente'];
            $i++;
         }

         if ($_POST['maxUtenti'] < count($arrayEmail)) { //se il numero di partecipanti con quell'interesse < numero di utenti che hanno quell'interesse [prendi in modo random]
            $emailRandom = array_rand($arrayEmail, $_POST['maxUtenti']);

            try {
               for ($i = 0; $i < count($emailRandom); $i++) {
                  $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$emailRandom[$i]] . "', 1);");
                  $inviti->execute();
               }
            } catch (PDOException $e) {
               echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
               exit();
            }
         } else {

            for ($i = 0; $i < count($arrayEmail); $i++) {

               $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$i] . "', 1);");
               $inviti->execute();
            }
         }
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
      exit();
   }
} catch (PDOException $e) {
   echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
   exit();
}



// Creato il sondaggio, se il creatore era un utente, questo viene reindirizzato alla sua homepage
if (isset($_SESSION['loggedPremium'])) {
   header("Location:form_homePagePremium.php");
}
// Altrimenti alla homepage dell'azienda
else {
   header("Location:form_homePageAzienda.php");
}