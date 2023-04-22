<?php
session_start();
require_once('pdo.php');
$manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
$bulk = new MongoDB\Driver\BulkWrite;
$timestamp = date('Y-m-d H:i:s');


if (isset($_POST['creaSondaggioBtn'])) {

   // CREAZIONE STRUTTURA SONDAGGIO
   if (isset($_POST['titoloSondaggio'])) {
      try {
         // Creazione della struttura del sondaggio
         $sondaggio = $pdo->prepare("CALL creaSondaggio('" . htmlspecialchars($_POST["titoloSondaggio"]) . "','" . $_POST["dataChiusura"] . "', " . $_POST["maxUtenti"] . ", '" . htmlspecialchars($_POST["parolaChiaveDominio"]) . "',@lastId);");
         $sondaggio->execute();
         $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
         $idSondaggio = $row['lastId'];

         $logSondaggio = [
            'timestamp' => $timestamp,
            'database' => 'ProgettoBasi',
            'tabella' => 'Sondaggio',
            'operazione' => 'insert',
            'data' => [
               'Codice' => $idSondaggio,
               'Titolo' => $_POST["titoloSondaggio"],
               'Data di apertura' => $timestamp,
               'Data di chiusura' => $_POST["dataChiusura"],
               'Stato' => 'APERTO',
               'Numero max di utenti' => $_POST["maxUtenti"],
               'Dominio del sondaggio' => $_POST["parolaChiaveDominio"]
            ]
         ];

         $bulk->insert($logSondaggio);


         // Creazione del creatore del sondaggio -> distinguere i due casi: 
         // se il sondaggio è stato creato da un premium chiamare creatoreSondaggioUser(email, idSondaggio)
         // se invece il creatore è un'azienda creatoreSondaggioAzienda(codFis, idSondaggio)
         if (isset($_SESSION['loggedPremium'])) {
            $mail = $_SESSION['email'];
            $creatore_sondaggio = $pdo->prepare("CALL creatoreSondaggioUser('$mail', '$idSondaggio');");

            $logCreatoreUser = [
               'timestamp' => $timestamp,
               'database' => 'ProgettoBasi',
               'tabella' => 'Creazione_U',
               'operazione' => 'insert',
               'data' => [
                  'Email creatore' => $mail,
                  'Codice sondaggio' => $idSondaggio,
               ]
            ];

            $bulk->insert($logCreatoreUser);

         } else {
            $codFis = $_SESSION['codFiscale'];
            $creatore_sondaggio = $pdo->prepare("CALL creatoreSondaggioAzienda('$codFis', '$idSondaggio');");

            $logCreatoreAzienda = [
               'timestamp' => $timestamp,
               'database' => 'ProgettoBasi',
               'tabella' => 'Creazione_A',
               'operazione' => 'insert',
               'data' => [
                  'Codice fiscale creatore' => $codFis,
                  'Codice sondaggio' => $idSondaggio,
               ]
            ];

            $bulk->insert($logCreatoreAzienda);
         }
         $creatore_sondaggio->execute();
      } catch (PDOException $e) {
         echo ("[ERRORE] Creazione sondaggio non riuscita. Errore: " . $e->getMessage());
         exit();
      }
   }

   // CREAZIONE DOMANDE SONDAGGIO
   if (isset($_POST['testoDomanda']) && isset($_POST['punteggioDomanda'])) {

      try {
         for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {

            // Inserimento dentro la store procedure della DOMANDA
            // Caso in cui il sondaggio è inserito da utente
            if (isset($_SESSION['loggedPremium'])) {

               if ($_FILES["foto"]["error"][$i] === 4) { // L'immagine non è presente
                  $domanda = $pdo->prepare("CALL inserisciDomanda('" . htmlspecialchars($_POST["testoDomanda"][$i]) . "',NULL, '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                  $domanda->execute();

                  $logDomanda = [
                     'timestamp' => $timestamp,
                     'database' => 'ProgettoBasi',
                     'tabella' => 'Domanda',
                     'operazione' => 'insert',
                     'data' => [
                        'Id domanda' => $lastIdDom,
                        'Testo' => $_POST["testoDomanda"][$i],
                        'Foto' => NULL,
                        'Punteggio' => $_POST["punteggioDomanda"][$i]
                     ]
                  ];

                  $bulk->insert($logDomanda);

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

                     $domanda = $pdo->prepare("CALL inserisciDomanda('" . htmlspecialchars($_POST["testoDomanda"][$i]) . "','" . $foto . "','" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                     $domanda->execute();

                     $logDomanda = [
                        'timestamp' => $timestamp,
                        'database' => 'ProgettoBasi',
                        'tabella' => 'Domanda',
                        'operazione' => 'insert',
                        'data' => [
                           'Id domanda' => $lastIdDom,
                           'Testo' => $_POST["testoDomanda"][$i],
                           'Foto' => $foto,
                           'Punteggio' => $_POST["punteggioDomanda"][$i]
                        ]
                     ];

                     $bulk->insert($logDomanda);
                  }
               }
               
               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
               $lastIdDom = $row['lastId'];

               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
               $lastIdDom = $row['lastId'];

               $domandaUser = $pdo->prepare("call inserisciDomandaUtente('" . $_SESSION['email'] . "', $lastIdDom)");
               $domandaUser->execute();

               $logInserimentoDomUser = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Inserimento_domuser',
                  'operazione' => 'insert',
                  'data' => [
                     'Email' => $_SESSION['email'],
                     'Id domanda' => $lastIdDom
                  ]
               ];

               $bulk->insert($logInserimentoDomUser);

               $composizione = $pdo->prepare("call inserisciComposizione($idSondaggio, $lastIdDom)");
               $composizione->execute();

               $logComposizioneU = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Composizione',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice sondaggio' => $idSondaggio,
                     'Id domanda' => $lastIdDom
                  ]
               ];

               $bulk->insert($logComposizioneU);


            } else { // Caso in cui il sondaggio è inserito da azienda 

               if ($_FILES["foto"]["error"][$i] === 4) { // L'immagine non è presente
                  $domanda = $pdo->prepare("CALL inserisciDomanda('" . htmlspecialchars($_POST["testoDomanda"][$i]) . "',NULL,  '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                  $domanda->execute();

                  // Prendo l'ultimo id tramite l'output della store procedure
                  $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
                  $lastIdDom = $row['lastId'];

                  $logDomanda = [
                     'timestamp' => $timestamp,
                     'database' => 'ProgettoBasi',
                     'tabella' => 'Domanda',
                     'operazione' => 'insert',
                     'data' => [
                        'Id domanda' => $lastIdDom,
                        'Testo' => $_POST["testoDomanda"][$i],
                        'Foto' => NULL,
                        'Punteggio' => $_POST["punteggioDomanda"][$i]
                     ]
                  ];

                  $bulk->insert($logDomanda);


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

                     $domanda = $pdo->prepare("CALL inserisciDomanda('" . htmlspecialchars($_POST["testoDomanda"][$i]) . "','" . $foto . "',  '" . $_POST["punteggioDomanda"][$i] . "', @lastId);");
                     $domanda->execute();


                     $logDomanda = [
                        'timestamp' => $timestamp,
                        'database' => 'ProgettoBasi',
                        'tabella' => 'Domanda',
                        'operazione' => 'insert',
                        'data' => [
                           'Id domanda' => $lastIdDom,
                           'Testo' => $_POST["testoDomanda"][$i],
                           'Foto' => $foto,
                           'Punteggio' => $_POST["punteggioDomanda"][$i]
                        ]
                     ];

                     $bulk->insert($logDomanda);

                  }
               }
               // Prendo l'ultimo id tramite l'output della store procedure
               $row = $pdo->query("SELECT @lastId AS lastId")->fetch();
               $lastIdDom = $row['lastId'];
               $domandaAzienda = $pdo->prepare("call inserisciDomandaAzienda('" . $_SESSION['codFiscale'] . "', $lastIdDom)");
               $domandaAzienda->execute();


               $logInserimentoDomAzienda = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Inserimento_domazienda',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice Fiscale' => $_SESSION['codFiscale'],
                     'Id domanda' => $lastIdDom
                  ]
               ];

               $bulk->insert($logInserimentoDomAzienda);

               $composizione = $pdo->prepare("call inserisciComposizione($idSondaggio, $lastIdDom)");
               $composizione->execute();

               $logComposizioneA = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Composizione',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice sondaggio' => $idSondaggio,
                     'Id domanda' => $lastIdDom
                  ]
               ];

               $bulk->insert($logComposizioneA);
            }



            if ($_POST['tipoRisposta'][$i] === 'chiusa') {

               // Inserimento dentro tabella CHIUSA della domanda
               $chiusa = $pdo->prepare("CALL inserisciDomandaChiusa('" . $lastIdDom . "')");
               $chiusa->execute();

               $logChiusa = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Chiusa',
                  'operazione' => 'insert',
                  'data' => [
                     'Id domanda chiusa' => $lastIdDom
                  ]
               ];

               $bulk->insert($logChiusa);


               // Inserimento delle varie opzioni alla domanda chiusa
               $opz1 = $pdo->prepare("CALL inserisciOpzione(1,'" . $lastIdDom . "','" . htmlspecialchars($_POST["opzione1"][$i]) . "');");
               $opz1->execute();

               $logOpzione1 = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Opzione',
                  'operazione' => 'insert',
                  'data' => [
                     'Numero' => 1,
                     'Id domanda chiusa' => $lastIdDom,
                     'Opzione 1' => $_POST["opzione1"][$i]
                  ]
               ];

               $bulk->insert($logOpzione1);

               $opz2 = $pdo->prepare("CALL inserisciOpzione(2,'" . $lastIdDom . "','" . htmlspecialchars($_POST["opzione2"][$i]) . "');");
               $opz2->execute();

               $logOpzione2 = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Opzione',
                  'operazione' => 'insert',
                  'data' => [
                     'Numero' => 2,
                     'Id domanda chiusa' => $lastIdDom,
                     'Opzione 2' => $_POST["opzione2"][$i]
                  ]
               ];

               $bulk->insert($logOpzione2);

               $opz3 = $pdo->prepare("CALL inserisciOpzione(3,'" . $lastIdDom . "','" . htmlspecialchars($_POST["opzione3"][$i]) . "');");
               $opz3->execute();

               $logOpzione3 = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Opzione',
                  'operazione' => 'insert',
                  'data' => [
                     'Numero' => 3,
                     'Id domanda chiusa' => $lastIdDom,
                     'Opzione 3' => $_POST["opzione3"][$i]
                  ]
               ];

               $bulk->insert($logOpzione3);

               $opz4 = $pdo->prepare("CALL inserisciOpzione(4,'" . $lastIdDom . "','" . htmlspecialchars($_POST["opzione4"][$i]) . "');");
               $opz4->execute();

               $logOpzione4 = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Opzione',
                  'operazione' => 'insert',
                  'data' => [
                     'Numero' => 4,
                     'Id domanda chiusa' => $lastIdDom,
                     'Opzione 4' => $_POST["opzione4"][$i]
                  ]
               ];

               $bulk->insert($logOpzione4);

            } else {
               // Inserimento dentro la tabella APERTA della domanda
               $aperta = $pdo->prepare("CALL inserisciDomandaAperta('" . $lastIdDom . "', " . $_POST["maxCaratteri"][$i] . ");");
               $aperta->execute();

               $logAperta = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Aperta',
                  'operazione' => 'insert',
                  'data' => [
                     'Id domanda chiusa' => $lastIdDom,
                     'Max caratteri risposta' => $_POST["maxCaratteri"][$i]
                  ]
               ];

               $bulk->insert($logAperta);
            }
         }
      } catch (PDOException $e) {
         echo ("[ERRORE] Inserimento domanda non riuscita. Errore: " . $e->getMessage());
         exit();
      }
   }

   // CREAZIONE INVITI
   try {
      // Invito mandato da un utente premium
      if (isset($_SESSION['loggedPremium']) === true) {
         if (isset($_POST['utenteInvitato'])) { // Se almeno un utente è stato invitato
            for ($i = 0; $i < count($_POST['utenteInvitato']); $i++) {
               $inviti = $pdo->prepare("CALL inserisciInvito('" . $_POST['utenteInvitato'][$i] . "', $idSondaggio);");
               $inviti->execute();

               $logInvitiPremium = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Invito',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice sondaggio' => $idSondaggio,
                     'Email utente invitato' => $_POST['utenteInvitato'][$i],
                     'Esito' => NULL
                  ]
               ];

               $bulk->insert($logInvitiPremium);


            }
         }
      }

      // Invito mandato da una azienda
      else {

         $emailInteressati = $pdo->prepare("SELECT emailUtente FROM INTERESSE WHERE parolaChiaveDominio = '" . htmlspecialchars($_POST['parolaChiaveDominio']) . "'");
         $emailInteressati->execute();

         $arrayEmail = [];
         $i = 0;
         while ($email = $emailInteressati->fetch()) {
            $arrayEmail[$i] = $email['emailUtente'];
            $i++;
         }

         // Se il numero max di partecipanti al sondaggio definito nella creazione < numero di utenti che hanno quell'interesse [prendi in modo random]
         if ($_POST['maxUtenti'] < count($arrayEmail)) {
            $emailRandom = array_rand($arrayEmail, $_POST['maxUtenti']);
            for ($j = 0; $j < $_POST['maxUtenti']; $j++) {
               $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$emailRandom[$j]] . "', $idSondaggio);");
               $inviti->execute();

               $logInvitiAzienda = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Invito',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice sondaggio' => $idSondaggio,
                     'Email utente invitato' => $arrayEmail[$emailRandom[$j]],
                     'Esito' => NULL
                  ]
               ];

               $bulk->insert($logInvitiAzienda);
            }
         } else {

            for ($i = 0; $i < count($arrayEmail); $i++) {

               $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$i] . "', $idSondaggio);");
               $inviti->execute();

               $logInvitiAzienda = [
                  'timestamp' => $timestamp,
                  'database' => 'ProgettoBasi',
                  'tabella' => 'Invito',
                  'operazione' => 'insert',
                  'data' => [
                     'Codice sondaggio' => $idSondaggio,
                     'Email utente invitato' => $arrayEmail[$i],
                     'Esito' => NULL
                  ]
               ];

               $bulk->insert($logInvitiAzienda);
            }
         }
      }
   } catch (PDOException $e) {
      echo ("[ERRORE] Creazione invito non riuscita. Errore: " . $e->getMessage());
      exit();
   }
}


$manager->executeBulkWrite('progettoBasi.Log', $bulk);

// Creato il sondaggio, se il creatore era un utente, questo viene reindirizzato alla sua homepage
if (isset($_SESSION['loggedPremium'])) {
   header("Location:form_homePagePremium.php");
}
// Altrimenti alla homepage dell'azienda
else {
   header("Location:form_homePageAzienda.php");
}