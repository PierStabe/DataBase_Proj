<?php

session_start();
if (!isset($_SESSION['loggedPremium']) || $_SESSION['loggedPremium'] !== true) {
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

    $sql_mipiace = $pdo->prepare("SELECT SUM(CASE WHEN MIPIACE.valutazione = 'like' THEN 1 ELSE 0 END) AS like_count, 
    SUM(CASE WHEN MIPIACE.valutazione = 'dislike' THEN 1 ELSE 0 END) AS dislike_count 
    FROM MIPIACE WHERE idSondaggio = $codice");
    $sql_mipiace->execute();
    $mipiace = $sql_mipiace->fetch();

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <title>EFORM</title>

    <style>
        .btn {
            display: inline-block;
            padding: 10px 8px;
            background-color: #9900CC;
            color: #FFF;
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
                    <img src="../img/questions.png" alt="Logo di EFORM" width="50" height="50"
                        class="d-inline-block align-text-top">
                    EFORM
                </a>
            </div>
        </nav>

        <h2 class="text-center">Statistiche</h2>
        <hr>

    </header>


    <main>

        <form action="form_homeStatistiche.php" method="post">
            <br><br>
            <div class="card container text-center" style="width: 50rem;">
                <div class="card-body">
                    <?php
                    echo '
                    <h4 class="card-title"><b>' . $titolo . '</b></h4>
                    <h6 class="card-subtitle mb-3"><b>' . $dominio . '</b></h6>
                    <p class="card-text">' . $descrizione . '</p><br>
                    <p>Valutazione degli utenti al sondaggio</p>
                    ';
                    if ($mipiace['like_count'] == null && $mipiace['dislike_count'] == null) {
                        echo '
                            <p>
                            <img src="../img/like.png" alt="like png" width="25" height="25">
                            <b>Mi piace: 0</b>
                            <img src="../img/dislike.png" alt="dislike png" width="25" height="25">
                            <b>Non Mi piace: 0</b>
                            </p>
                        ';
                    }
                    else {
                        echo '
                            <p>
                                <img src="../img/like.png" alt="like png" width="25" height="25">
                                <b>Mi piace: ' . $mipiace['like_count']. '</b>
                                <img src="../img/dislike.png" alt="dislike png" width="25" height="25">
                                <b>Non Mi piace: ' . $mipiace['dislike_count']. '</b>
                            </p>
                        ';
                    }
                    ?>
                </div>
            </div>


            <!-- ciclo while che preleva le domande e le relative risposte dal sondaggio -->
            <?php
            // Prendo iterativamente le domande 
            while ($domande = $res_domande->fetch()) {

                // Salvo l'id della domanda corrente
                $domandaId = $domande['id'];

                // Per gestire la visualizzazione delle domande aperte o chiuse controllo se l'id della domanda corrente si trova dentro la tabella delle domande chiuse
                try {
                    $sql_tipoDomanda = "SELECT count(*) AS 'counter' FROM DOMANDA, CHIUSA WHERE DOMANDA.id = CHIUSA.idDomandaChiusa AND $domandaId = CHIUSA.idDomandaChiusa";
                    $domadaChiusa = $pdo->prepare($sql_tipoDomanda);
                    $domadaChiusa->execute();
                } catch (PDOException $e) {
                    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
                    exit();
                }


                $tipoDomanda = $domadaChiusa->fetch();
                // Trova la corrispondenza dell'id della domanda nella tabella CHIUSA, perciò implemento la visualizzazione per le domande chiuse
                if ($tipoDomanda['counter'] == 1) {
                    // Prelevo le possibili opzioni della domanda corrente
                    try {
                        $sql_risposte = "SELECT OPZIONE.testo FROM DOMANDA, CHIUSA, OPZIONE WHERE DOMANDA.id = CHIUSA.idDomandaChiusa AND DOMANDA.id = $domandaId AND CHIUSA.idDomandaChiusa = OPZIONE.idDomandaChiusa";
                        $res_risposte = $pdo->prepare($sql_risposte);
                        $res_risposte->execute();

                        $sql_rispChiuseTot = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId");
                        $sql_rispChiuseTot->execute();
                        $totRispChiuse = $sql_rispChiuseTot->fetch();


                        $sql_opz1 = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId AND numeroOpzione = 1");
                        $sql_opz1->execute();
                        $perceOpz1 = $sql_opz1->fetch();

                        $sql_em1 = $pdo->prepare("SELECT emailUtente FROM RISPOSTA_CHIUSA WHERE idDomandaChiusa = $domandaId AND numeroOpzione = 1");
                        $sql_em1->execute();
                        

                        $sql_opz2 = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId AND numeroOpzione = 2");
                        $sql_opz2->execute();
                        $perceOpz2 = $sql_opz2->fetch();

                        $sql_em2 = $pdo->prepare("SELECT emailUtente FROM RISPOSTA_CHIUSA WHERE idDomandaChiusa = $domandaId AND numeroOpzione = 2");
                        $sql_em2->execute();
                        

                        $sql_opz3 = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId AND numeroOpzione = 3");
                        $sql_opz3->execute();
                        $perceOpz3 = $sql_opz3->fetch();

                        $sql_em3 = $pdo->prepare("SELECT emailUtente FROM RISPOSTA_CHIUSA WHERE idDomandaChiusa = $domandaId AND numeroOpzione = 3");
                        $sql_em3->execute();
                        

                        $sql_opz4 = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId AND numeroOpzione = 4");
                        $sql_opz4->execute();
                        $perceOpz4 = $sql_opz4->fetch();

                        $sql_em4 = $pdo->prepare("SELECT emailUtente FROM RISPOSTA_CHIUSA WHERE idDomandaChiusa = $domandaId AND numeroOpzione = 4");
                        $sql_em4->execute();
                        
                    } catch (PDOException $e) {
                        echo ("[ERRORE] Dati risposta non estratti. Errore: " . $e->getMessage());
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
                                echo '
                                <img src="../foto/' . $domande['foto'] . '" width=500> <br><br> ';
                            }
                            
                            //risposta 1
                            if($perceOpz1['contatore'] >= 1) {
                                echo '<label style="width:70px"><b>' . round((($perceOpz1['contatore'] / $totRispChiuse['contatore']) * 100), 2) . '% </b></label>';
                            } else {
                                echo '<label style="width:70px"><b> 0% </b></label>';
                            }
                            echo '
                                <select name="emailOp1" id="email" style="width: 250px; margin-right: 20px">
                                <option value="utente">Utenti che hanno risposto</option>';
                                while ($emailU1 = $sql_em1->fetch()) { // Inserisco nella select le email degli utenti che hanno selezionato l'opzione
                                    echo '<option value="' . $emailU1['emailUtente'] . '">' . $emailU1['emailUtente'] . '</option><br>';
                                }

                            echo '
                                <input type="radio" id="btnOpzione1" value="' . $ris[0] . '" name="' . $domandaId . '" disabled/>
                                <label for="' . $domandaId . '" style="margin-right: 20px; width:350px">' . $ris[0] . '</label>';
                                
                            
                            //risposta2
                            if($perceOpz2['contatore'] >= 1) {
                                echo '<br><label style="width:70px"><b>' . round((($perceOpz2['contatore'] / $totRispChiuse['contatore']) * 100), 2) . '% </b></label>';
                            } else {
                                echo '<br><label style="width:70px"><b> 0% </b></label>';
                            }    
                            echo '
                                <select name="emailOp2" id="email" style="width: 250px; margin-right: 20px">
                                <option value="utente">Utenti che hanno risposto</option>';
                                while ($emailU2 = $sql_em2->fetch()) { // Inserisco nella select le email degli utenti che hanno selezionato l'opzione
                                    echo '<option value="' . $emailU2['emailUtente'] . '">' . $emailU2['emailUtente'] . '</option><br>';
                                }
                            echo '
                                <input type="radio" id="btnOpzione2" value="' . $ris[1] . '" name="' . $domandaId . '" disabled/>
                                <label for="' . $domandaId . '" style="margin-right: 10px; width:350px">' . $ris[1] . '</label>';

                            
                            //risposta3
                            if($perceOpz3['contatore'] >= 1) {
                                echo '<br><label style="width:70px"><b>' . round((($perceOpz3['contatore'] / $totRispChiuse['contatore']) * 100), 2) . '% </b></label>';
                            } else {
                                echo '<br><label style="width:70px"><b> 0% </b></label>';
                            }
                            echo '
                                <select name="emailOp3" id="email" style="width: 250px; margin-right: 20px">
                                <option value="utente">Utenti che hanno risposto</option>';
                                while ($emailU3 = $sql_em3->fetch()) { // Inserisco nella select le email degli utenti che hanno selezionato l'opzione
                                    echo '<option value="' . $emailU3['emailUtente'] . '">' . $emailU3['emailUtente'] . '</option><br>';
                                }
                            echo '
                                <input type="radio" id="btnOpzione3" value="' . $ris[2] . '" name="' . $domandaId . '" disabled/>
                                <label for="' . $domandaId . '" style="margin-right: 10px; width:350px">' . $ris[2] . '</label>';
                                
                            
                            //risposta 4
                            if($perceOpz4['contatore'] >= 1) {
                                echo '<br><label style="width:70px"><b>' . round((($perceOpz4['contatore'] / $totRispChiuse['contatore']) * 100), 2) . '% </b></label>';
                            } else {
                                echo '<br><label style="width:70px"><b> 0% </b></label>';
                            }
                            echo '
                                <select name="emailOp4" id="email" style="width: 250px; margin-right: 20px">
                                <option value="utente">Utenti che hanno risposto</option>';
                                while ($emailU4 = $sql_em4->fetch()) { // Inserisco nella select le email degli utenti che hanno selezionato l'opzione
                                    echo '<option value="' . $emailU4['emailUtente'] . '">' . $emailU4['emailUtente'] . '</option><br>';
                                }                            
                            echo '
                                <input type="radio" id="btnOpzione4" value="' . $ris[3] . '" name="' . $domandaId . '" disabled/>
                                <label for="' . $domandaId . '" style="margin-right: 10px; width:350px">' . $ris[3] . '</label>';
                                
                            
                            echo'<br>
                                <label><b>Risposte totali :  '.$totRispChiuse['contatore'].' risposte</b></label>
                            </p>
                        </div>
                    </div>     
                    ';                    
                }

                // Non trova la corrispondenza dell'id della domanda nella tabella CHIUSA, perciò implemento la visualizzazione per le domande aperte
                else {

                    $sqlAperta = $pdo->prepare("SELECT * FROM DOMANDA, RISPOSTA_APERTA WHERE id = idDomandaAperta AND id = $domandaId");
                    $sqlAperta->execute();

                    // Stampo la text area                    
                    echo '
                    <br> 
                    <div class="card container" style="width: 50rem;">
                        <div class="card-body">
                            <p class="card-text"><b>' . $domande['testo'] . '</b></p>';

                            if ($domande['foto']) {
                                echo '
                                <img src="../foto/' . $domande['foto'] . '" width=500> <br><br> ';
                            }

                            echo '
                            <p class="card-text">                    
                                <div class="row align-items-start">
                                    <div class="col">
                                        <textarea id="rispostaAperta" name="rispostaAperta ' . $domandaId . '" rows="3" cols="35" disabled></textarea>
                                    </div>
                                    <div class="col">';

                                    $lunghezza_minima = PHP_INT_MAX;
                                    $lunghezza_massima = 0;
                                    $lunghezza_media = 0;
                                    $nrRisposte = 0;

                                    

                                    while ($risposteAp = $sqlAperta->fetch()) { // Scorro le risposte aperte

                                        $lunghezza = strlen($risposteAp['testo']); // Lunghezza stringa corrente

                                        if ($lunghezza < $lunghezza_minima) {
                                            $lunghezza_minima = $lunghezza;
                                        }
                                        if ($lunghezza > $lunghezza_massima) {
                                            $lunghezza_massima = $lunghezza;
                                        }
                                        $lunghezza_media = $lunghezza_media + $lunghezza;
                                        $nrRisposte++;
                                    }
                                    if ($nrRisposte != 0) {
                                        $lunghezza_media = round(($lunghezza_media/$nrRisposte), 2);
                                    } else {
                                        $lunghezza_minima = 0;
                                    }
                                    
                                    echo '
                                       <b> Risposta più corta : ' . $lunghezza_minima . ' </b><br>
                                       <b> Risposta più lunga : ' . $lunghezza_massima . ' </b> <br>
                                       <b> Media caratteri utilizzati : ' . $lunghezza_media . ' </b><br>
                                    </div>
                                </div>
                            </p>
                        </div>
                    </div>    
                ';
                }
            }
            ?>


            <!-- Bottone per salvare le risposte date -->
            <div class="container text-center">
                <input class="btn my-4" type='submit' name='tornaIndietro' value='Torna indietro'>
            </div><br><br>

        </form>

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