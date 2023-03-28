<?php

session_start();
if (!isset($_SESSION['loggedU']) || $_SESSION['loggedU'] !== true) {
    //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
    header('Location: form_login_user.php');
    exit();
}

$codice = $_GET["codice"]; // Con il metodo GET prelevo dal link il parametro del sondaggio passato (il codice relativo allo specifico sondaggio)

// Connetto il DB
require_once('pdo.php');

try {
    // Estraggo i dati del sondaggio per mostrarli all'utente
    $sql_sondaggio = "SELECT * FROM SONDAGGIO, DOMINIO WHERE parolaChiave = parolaChiaveDominio AND codice = $codice";
    $res_sondaggio = $pdo->prepare($sql_sondaggio);
    $res_sondaggio->execute();
    $dati_sondaggio = $res_sondaggio->fetch();
    $titolo = $dati_sondaggio['titolo'];
    $dominio = $dati_sondaggio['parolaChiaveDominio'];
    $descrizione = $dati_sondaggio['descrizione'];

    // Prelevo le domande dal sondaggio selezionato
    $sql_domande = "SELECT * FROM SONDAGGIO, DOMANDA, COMPOSIZIONE WHERE SONDAGGIO.codice = COMPOSIZIONE.codiceSondaggio AND COMPOSIZIONE.idDomanda = DOMANDA.id AND SONDAGGIO.codice = $codice";
    $res_domande = $pdo->prepare($sql_domande);
    $res_domande->execute();
} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}

?>



<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Importo la libreria CSS di Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <title>Your Survey</title>

    <style>
        .btn {
            display: inline-block;
            padding: 10px 8px;
            background-color: #9900CC;
            color: #FFF;
            width: 200px;
            border: 1px solid #222;
            border-radius: 10px;
            text-decoration: none;
            font-family: 'Noto Sans', sans-serif;
            font-size: 13px;
            cursor: pointer;
        }

        .footer-text {
            color: #FFF;
            font-size: 12px;
            font-style: italic;
        }
    </style>

</head>

<body class="container my-3">

    <header>

        <nav class="navbar" data-bs-theme="dark" style="background-color: #9900CC;">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="../img/questions.png" alt="Logo di Your Survey" width="50" height="50" class="d-inline-block align-text-top">
                    Your Survey
                </a>
            </div>
        </nav><br>

        <!-- Bottoni -->
        <div class="container text-center">
            <?php
            //L'utente viene reindirizzato alla sua homepage in base al tipo di utente che è
            if (isset($_SESSION['loggedAdmin'])) {
                echo '<a class="btn my-2 mx-2" href="form_homePageAdmin.php">Home</a>';
            } else if (isset($_SESSION['loggedPremium'])) {
                echo '<a class="btn my-2 mx-2" href="form_homePagePremium.php">Home</a>';
            } else {
                echo '<a class="btn my-2 mx-2" href="form_homePageUser.php">Home</a>';
            }
            ?>
        </div>
        <hr>

        <div class="text-center">
            <h2>Risposte Sondaggio</h2>
            <hr>
            <p>Gentile utente, qui puoi visualizzare le risposte che tu hai dato al sondaggio. Le risposte sono visibili unicamente a te.
                <br>Se vuoi consultare le statistiche relative alle diverse risposte, consulta l'apposita sezione "Statistiche" tornando alla tua home page
            </p>
        </div>

    </header>


    <main>

        <br><br>
        <div class="card container text-center" style="width: 50rem;">
            <div class="card-body">
                <?php
                echo '
                    <h4 class="card-title"><b>' . $titolo . '</b></h4>
                    <h6 class="card-subtitle mb-3"><b>' . $dominio . '</b></h6>
                    <p class="card-text">' . $descrizione . '</p>
                    ';
                ?>
            </div>
        </div>


        <!-- ciclo while che preleva le domande e le relative risposte dal sondaggio -->
        <?php
        // Prendo iterativamente le domande 
        while ($domande = $res_domande->fetch()) {

            // Salvo l'id della domanda corrente
            $domandaId = $domande['id'];
            $mail = $_SESSION['email'];

            // Per gestire la visualizzazione delle domande aperte o chiuse controllo se l'id della domanda corrente si trova dentro la tabella delle domande chiuse
            try {
                $sql_tipoDomanda = "SELECT count(*) AS 'counter' FROM DOMANDA, CHIUSA WHERE DOMANDA.id = CHIUSA.idDomandaChiusa AND $domandaId = CHIUSA.idDomandaChiusa";
                $domadaChiusa = $pdo->prepare($sql_tipoDomanda);
                $domadaChiusa->execute();
            } catch (PDOException $e) {
                echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
                exit();
            }


            // Trova la corrispondenza dell'id della domanda nella tabella CHIUSA, perciò implemento la visualizzazione per le domande chiuse
            $tipoDomanda = $domadaChiusa->fetch();
            if ($tipoDomanda['counter'] == 1) {
                
                try {
                    // Prelevo l'opzione selezionata dall'utente
                    $sql_opzioneSelezionata = $pdo->prepare("SELECT * FROM RISPOSTA_CHIUSA WHERE emailUtente = '$mail' AND idDomandaChiusa = $domandaId");
                    $sql_opzioneSelezionata->execute();
                    $res_nrOpzione = $sql_opzioneSelezionata->fetch();
                    $nrOpzione = $res_nrOpzione['numeroOpzione'];

                    // Prelevo le possibili opzioni della domanda corrente
                    $sql_risposte = "SELECT OPZIONE.testo FROM DOMANDA, CHIUSA, OPZIONE WHERE DOMANDA.id = CHIUSA.idDomandaChiusa AND DOMANDA.id = $domandaId AND CHIUSA.idDomandaChiusa = OPZIONE.idDomandaChiusa";
                    $res_risposte = $pdo->prepare($sql_risposte);
                    $res_risposte->execute();
                } catch (PDOException $e) {
                    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
                    exit();
                }

                $ris = [];
                $i = 0;
                while ($risposte_possibili = $res_risposte->fetch()) {
                    $ris[$i] = $risposte_possibili['testo'];
                    $i++;
                }

                echo '
                    <br> 
                    <div class="card container" style="width: 50rem;">
                        <div class="card-body">
                            <p class="card-text"><b>' . $domande['testo'] . '</b></p>
                            <p class="card-text">';

                if ($domande['foto']) {
                    echo '<img src="../foto/' . $domande['foto'] . '" width=500> <br><br> ';
                }

                for ($var = 1; $var <= count($ris); $var++) {
                    if($var == $nrOpzione) { // Controllo se l'opzione corrente è l'opzione che era stata selezionata
                        echo '
                        <input type="radio" id="btnOpzione" value="' . $ris[$var-1] . '" name="' . $domandaId . '" checked="checked"/>
                        <label for="' . $domandaId . '">' . $ris[$var-1] . '</label><br>
                        ';
                    }
                    else {
                        echo '
                        <input type="radio" id="btnOpzione" value="' . $ris[$var-1] . '" name="' . $domandaId . '" disabled="disabled"/>
                        <label for="' . $domandaId . '">' . $ris[$var-1] . '</label><br>
                        ';
                    }
                }

                echo '
                            </p>
                        </div>
                    </div>                        
                ';
            }

            // Non trova la corrispondenza dell'id della domanda nella tabella CHIUSA, perciò implemento la visualizzazione per le domande aperte
            else {
                try {
                    // Prelevo la risposta data dall'utente
                    $sql_rispostaAperta = $pdo->prepare("SELECT * FROM RISPOSTA_APERTA WHERE emailUtente = '$mail' AND idDomandaAperta = $domandaId");
                    $sql_rispostaAperta->execute();
                    $res_aperta = $sql_rispostaAperta->fetch();
                    $risAperta = $res_aperta['testo'];
                } catch (PDOException $e) {
                    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
                    exit();
                }
                
                // Stampo la text area                    
                echo '
                    <br> 
                    <div class="card container" style="width: 50rem;">
                        <div class="card-body">
                            <p class="card-text"><b>' . $domande['testo'] . '</b></p>';

                if ($domande['foto']) {
                    echo '<img src="../foto/' . $domande['foto'] . '" width=500> <br><br> ';
                }

                echo '<p class="card-text">

                                <label for="rispostaAperta">Ecco la tua risposta:</label><br>
                                <textarea id="rispostaAperta" name="' . $domandaId . '" rows="5" cols="98" disabled="disabled">' . $risAperta . '</textarea>
                                
                            </p>
                        </div>
                    </div>                        
                ';
            }
        }
        ?>
        <br><br><br>

    </main>


    <footer class="footer-text">

        <div class="container my-3" style="max-width: 1800px; background-color: #9900CC; padding: 15px;">

            <div class="container text-center">
                <div class="row align-items-start">
                    <div class="col">
                        <h5>Credits</h5>
                        <small>
                            <p>Roberto Mitugno 0000970439<br>Piero Stabellini 0000975120</p>
                        </small>

                        <h5>Contattaci</h5>
                        <small>
                            <p>roberto.mitugno@studio.unibo.it<br>piero.stabellini@studio.unibo.it</p>
                        </small>
                    </div>
                    <div class="col">
                        <br>
                        <h5>Informazioni sul corso</h5>
                        <small>
                            <p>Corso - Basi di Dati<br>Informatica Per Il Management - Unibo<br>Docente - Marco Di
                                Felice<br>Anno Accademico - 2022/23</p>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>