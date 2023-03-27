<?php
session_start();
require_once('pdo.php');

try {

   if (isset($_POST['titoloSondaggio'])) {
      try { 
         // Creazione della struttura del sondaggio
         $sondaggio = $pdo->prepare("CALL creaSondaggio('" . $_POST["titoloSondaggio"] . "','" . $_POST["dataChiusura"] . "', " . $_POST["maxUtenti"] . ", '" . $_POST["dominio"] . "','" . $_POST["descrizione"] . "',@lastId);");
         $sondaggio->execute();
         $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
         $idSondaggio = $row['lastId'];

         // Creazione del creatore del sondaggio -> distinguere i due casi: 
         // se il sondaggio è stato creato da un premium chiamare creatoreSondaggioUser(email, idSondaggio)
         // se invece il creatore è un'azienda creatoreSondaggioAzienda(codFis, idSondaggio)
         if (isset($_SESSION['loggedPremium'])) {
            $mail = $_SESSION['email'];
            $creatore_sondaggio = $pdo->prepare("CALL creatoreSondaggioUser('$mail', '$idSondaggio');");
         }
         else {
            $codFis = $_SESSION['codFiscale'];
            $creatore_sondaggio = $pdo->prepare("CALL creatoreSondaggioAzienda('$codFis', '$idSondaggio');");
         }
         $creatore_sondaggio->execute();

      } catch (PDOException $e) {
         echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
         exit();
      }

   }

   if (isset($_POST['testoDomanda']) && isset($_POST['punteggioDomanda'])) {

      try {
         for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {

            // Inserimento dentro la store procedure della DOMANDA
            // Caso in cui il sondaggio è inserito da utente metto il parametro creatore della procedure = 0
            if (isset($_SESSION['loggedPremium'])) {

               if ($_FILES["foto"]["error"][$i] === 4) { // L'immagine non è presente
                  $domanda = $pdo->prepare("CALL inserisciDomanda('" . $_POST["testoDomanda"][$i] . "',NULL, '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                  $domanda->execute();

               } else { // L'immagine è presente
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

                     $domanda = $pdo->prepare("CALL inserisciDomanda('" . $_POST["testoDomanda"][$i] . "','" . $foto . "','" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                     $domanda->execute();
                  }
               }

               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
               $lastIdDom = $row['lastId'];
               $domandaUser = $pdo->prepare("call inserisciDomandaUtente('" . $_SESSION['email'] . "', $lastIdDom)");
               $domandaUser->execute();

               $composizione = $pdo->prepare("call inserisciComposizione($idSondaggio, $lastIdDom)");
               $composizione->execute();


            } else { // Caso in cui il sondaggio è inserito da azienda metto il parametro creatore della procedure = 1

               if ($_FILES["foto"]["error"][$i] === 4) {
                  $domanda = $pdo->prepare("CALL inserisciDomanda('" . $_POST["testoDomanda"][$i] . "',NULL,  '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                  $domanda->execute();

               } else { // L'immagine è presente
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

                     $domanda = $pdo->prepare("CALL inserisciDomanda('" . $_POST["testoDomanda"][$i] . "','" . $foto . "',  '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                     $domanda->execute();
                  }
               }
               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
               $lastIdDom = $row['lastId'];
               $domandaAzienda = $pdo->prepare("call inserisciDomandaAzienda('" . $_SESSION['codFiscale'] . "', $lastIdDom)");
               $domandaAzienda->execute();


               $composizione = $pdo->prepare("call inserisciComposizione($idSondaggio, $lastIdDom)");
               $composizione->execute();
            }

            // Prendo l'ultimo id tramite l'output della store procedure
            $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
            $lastId = $row['lastId'];


            if ($_POST['tipoRisposta'][$i] === 'chiusa') {

               // Inserimento dentro tabella CHIUSA della domanda
               $chiusa = $pdo->prepare("CALL inserisciRispostaChiusa('" . $lastId . "')");
               $chiusa->execute();

               // Inserimento delle varie opzioni alla domanda chiusa
               $opz1 = $pdo->prepare("CALL inserisciOpzione(1,'" . $lastId . "','" . $_POST["opzione1"][$i] . "');");
               $opz1->execute();

               $opz2 = $pdo->prepare("CALL inserisciOpzione(2,'" . $lastId . "','" . $_POST["opzione2"][$i] . "');");
               $opz2->execute();

               $opz3 = $pdo->prepare("CALL inserisciOpzione(3,'" . $lastId . "','" . $_POST["opzione3"][$i] . "');");
               $opz3->execute();

               $opz4 = $pdo->prepare("CALL inserisciOpzione(4,'" . $lastId . "','" . $_POST["opzione4"][$i] . "');");
               $opz4->execute();
            } else {
               // Inserimento dentro la tabella APERTA della domanda
               $aperta = $pdo->prepare("CALL inserisciRispostaAperta('" . $lastId . "', " . $_POST["maxCaratteri"][$i] . ");");
               $aperta->execute();
            }
         }

      } catch (PDOException $e) {
         echo ("[ERRORE] Dati sondaggio non estrapolati. Errore: " . $e->getMessage());
         exit();
      }
   } else {
      header("Location:form_creaSondaggio.php?error=Campi sondaggio obbligati");
   }

   // Creato il sondaggio, se il creatore era un utente, questo viene reindirizzato alla sua homepage
   if (isset($_SESSION['loggedPremium'])) {
      header("Location:form_homePagePremium.php");
   }
   // Altrimenti alla homepage dell'azienda
   else {
      header("Location:form_homePageAzienda.php");
   }


   // INSERIMENTO DEGLI INVITI
   try {

      // Invito mandato da un utente premium
      if (isset($_SESSION['loggedPremium']) === true) {
         try {
            for ($i = 0; $i < count($_POST['utenteInvitato']); $i++) {

               $inviti = $pdo->prepare("CALL inserisciInvito('" . $_POST['utenteInvitato'][$i] . "', $idSondaggio);");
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
                  $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$emailRandom[$i]] . "', $idSondaggio);");
                  $inviti->execute();
               }
            } catch (PDOException $e) {
               echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
               exit();
            }
         } else {

            for ($i = 0; $i < count($arrayEmail); $i++) {

               $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$i] . "', $idSondaggio);");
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