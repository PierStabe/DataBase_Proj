<?php

session_start();
if (!isset($_SESSION['loggedU']) || $_SESSION['loggedU'] !== true) {
    //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
    header('Location: form_login_user.php');
    exit();
}

// Connetto il DB
require_once('pdo.php');

try {
    $mail = $_SESSION['email'];

    // Salvo nell'array sondaggiVotati tutti i sondaggi già valutati dall'utente
    $sql_like = $pdo->prepare("SELECT idSondaggio FROM MIPIACE WHERE emailUtente = '$mail'");
    $sql_like->execute();
    $sondaggiVotati = []; 
    while ($mipiace = $sql_like->fetch()) {
        $sondaggiVotati[] = $mipiace['idSondaggio'];
    }

    // Estraggo i dati dei sondaggi a cui l'utente ha partecipato per mostrarli nelle cards
    $procedure_sondaggi = $pdo->prepare("CALL mostraSondaggiInviti('$mail', 'Accettato')");
    $procedure_sondaggi->execute();
} catch (PDOException $e) {
    echo ("[ERRORE] Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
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

    <title>EFORM</title>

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
                    <img src="../img/questions.png" alt="Logo di EFORM" width="50" height="50" class="d-inline-block align-text-top">
                    EFORM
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

        <h1 class="text-center">Sondaggi a cui ho partecipato</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Questa è la pagina in cui puoi visualizzare i sondaggi a cui hai partecipato.
            Seleziona un sondaggio per vedere le risposte che hai dato</p><br>

    </header>


    <main>

        <form action="homePageUser.php" id="like" method="POST">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                while ($res_sondaggi = $procedure_sondaggi->fetch()) {
                    echo '
                    <div class="col">
                        <div class="card text-center">
                            <div class="card-body" style="height: 15rem;">
                                <h5 class="card-title">' . $res_sondaggi['titolo'] . '</h5>
                                <h6 class="card-subtitle mb-2 text-muted">' . $res_sondaggi['parolaChiave'] . '</h6>
                                <p class="card-text">' . $res_sondaggi['descrizione'] . '</p>';

                    // Controllo che l'utente abbia già votato il sondaggio
                    $idSondaggio = $res_sondaggi['codice'];
                    // L'utente ha già espresso un voto per il sondaggio in questione. I btn sono disabilitati
                    if (in_array($idSondaggio, $sondaggiVotati)) {
                        echo '
                                <p class="card-text"><i>Hai già votato!</i></p>
                                <span>
                                    <button type="submit" name="likeBtn" value="' . $idSondaggio . '" style = "border-radius: 10px; background-color: #9900CC; opacity: 30%" disabled>
                                        <img src="../img/like.png" alt="dislike png" width="50" height="50" hspace="10"/>
                                    </button>
                                    <button type="submit" name="dislikeBtn" value="' . $idSondaggio . '" style = "border-radius: 10px; background-color: #9900CC; opacity: 30%" disabled>
                                        <img src="../img/dislike.png" alt="dislike png" width="50" height="50" hspace="10"/>
                                    </button>
                                </span>';
                    }
                    // L'utente non ha ancora votato. I btn sono abilitati
                    else {
                        echo '
                                <p class="card-text"><i>Ti è piaciuto il sondaggio?</i></p>
                                <span>
                                    <button type="submit" name="likeBtn" value="' . $idSondaggio . '" style = "border-radius: 10px; background-color: #9900CC">
                                        <img src="../img/like.png" alt="dislike png" width="50" height="50" hspace="10"/>
                                    </button>
                                    <button type="submit" name="dislikeBtn" value="' . $idSondaggio . '" style = "border-radius: 10px; background-color: #9900CC">
                                        <img src="../img/dislike.png" alt="dislike png" width="50" height="50" hspace="10"/>
                                    </button>
                                </span>';
                    }
                    echo '
                            </div>
                            <div class="card-footer"> 
                                <small><a href="form_mostraSondaggioPartecipato.php?codice=' . $idSondaggio . '" style="color: #9900CC;">Vai al sondaggio</a></small>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </form>


        <br><br>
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