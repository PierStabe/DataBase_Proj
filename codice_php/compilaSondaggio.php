<?php
session_start();
require_once('pdo.php');
$manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
$bulk = new MongoDB\Driver\BulkWrite;
$timestamp = date('Y-m-d H:i:s');

// Viene premuto il pulsante di invio delle risposte del sondaggio
if (isset($_POST['inviaRispostaBtn'])) {

    $mail = $_SESSION['email'];

    // chiave => valore dove la chiave può essere DC (Domanda Chiusa) o DA (Domanda Aperta) e il valore è il testo dell'opzione selezionata
    foreach ($_POST as $tipoDomanda => $opzioneSelezionata) {
        $idDomanda = substr($tipoDomanda, 2);
        $opzioneParsata = htmlspecialchars($opzioneSelezionata);

        // INSERT dell'opzione selezionata dall'utente nella tabella RISPOSTA_CHIUSA
        if (str_starts_with($tipoDomanda, "DC")) {
            try {
                // Estraggo il numero dell'opzione corrispondente alla risposta data
                $res_opzione = $pdo->prepare("SELECT numero FROM OPZIONE WHERE idDomandaChiusa = $idDomanda AND testo = '$opzioneParsata'");
                $res_opzione->execute();
            } catch (PDOException $e) {
                echo ("[ERRORE] Id opzione non trovato. Errore: " . $e->getMessage());
                exit();
            }
            $numOpzione = $res_opzione->fetch();
            $idOpzione = $numOpzione['numero'];

            try {
                $chiusa = $pdo->prepare("CALL inserisciRispostaChiusa('$mail', $idOpzione, $idDomanda)");
                $chiusa->execute();

                $logRispostaChiusa = [
                    'timestamp' => $timestamp,
                    'database' => 'ProgettoBasi',
                    'tabella' => 'Risposta_chiusa',
                    'operazione' => 'insert',
                    'data' => [
                       'Email utente' => $mail,
                       'Id domanda chiusa' => $idDomanda,
                       'Numero opzione' => $idOpzione
                    ]
                 ];
        
                 $bulk->insert($logRispostaChiusa);

            } catch (PDOException $e) {
                echo ("[ERRORE] Inserimento risposta chiusa non riuscito. Errore: " . $e->getMessage());
                exit();
            }

            // Salvo l'id dell'ultima domanda (così si evita di salvare l'id del bottone, che sarebbe l'ultimo id passato con $_POST)
            // Servirà successivamente per estrarre il codice del sondaggio
            $penultimoIdDom = $idDomanda;
        }

        // INSERT della risposta aperta dell'utente nella tabella RISPOSTA_APERTA
        else if (str_starts_with($tipoDomanda, "DA")) {
            try {
                $aperta = $pdo->prepare("CALL inserisciRispostaAperta('$mail', '$opzioneParsata', $idDomanda)");
                $aperta->execute();

                $logRispostaAperta = [
                    'timestamp' => $timestamp,
                    'database' => 'ProgettoBasi',
                    'tabella' => 'Risposta_aperta',
                    'operazione' => 'insert',
                    'data' => [
                       'Email utente' => $mail,
                       'Id domanda chiusa' => $idDomanda,
                       'Testo' => $opzioneParsata
                    ]
                 ];
        
                 $bulk->insert($logRispostaAperta);
            } catch (PDOException $e) {
                echo ("[ERRORE] Inserimento risposta aperta non riuscito. Errore: " . $e->getMessage());
                exit();
            }
            $penultimoIdDom = $idDomanda;
        }

        // Viene passato il nome del bottone "inviaRisposta" e semplicemente lo ignoro
        else {
        }
    }


    // Prelevo il CODICE del SONDAGGIO per accettare l'invito di partecipazione 
    try {
        $res_codice = $pdo->prepare("SELECT codiceSondaggio FROM COMPOSIZIONE, DOMANDA WHERE id = $penultimoIdDom AND id = idDomanda");
        $res_codice->execute();
        $codice = $res_codice->fetch();
        $codice_sondaggio = $codice['codiceSondaggio'];
    } catch (PDOException $e) {
        echo ("[ERRORE] Id sondaggio non trovato. Errore: " . $e->getMessage());
        exit();
    }

    // Una volta che l'utente ha risposto al sondaggio, l'esito dell'invito di partecipazione al sondaggio passa a "Accettato". 
    // In questo modo l'utente non può più rispondere al sondaggio dalla sua homePage e il sondaggio va nella sezione dei sondaggi a cui l'utente ha risposto
    try {
        $accetta_invitoSondaggio = $pdo->prepare("CALL accettaInvito('$mail', $codice_sondaggio)");
        $accetta_invitoSondaggio->execute();
    } catch (PDOException $e) {
        echo ("[ERRORE] Accettazione invito non riuscita. Errore: " . $e->getMessage());
        exit();
    }


    $manager->executeBulkWrite('progettoBasi.Log', $bulk);

    //L'utente viene reindirizzato alla sua homepage in base al tipo di utente che è
    if (isset($_SESSION['loggedAdmin'])) {
        header("Location:form_homePageAdmin.php");
    } else if (isset($_SESSION['loggedPremium'])) {
        header("Location:form_homePagePremium.php");
    } else {
        header("Location:form_homePageUser.php");
    }
}


?>