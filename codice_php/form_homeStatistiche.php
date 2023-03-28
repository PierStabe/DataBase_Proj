<!-- PAGINA IN CUI L'UTENTE PUO' VISUALIZZARE LE STATISTICHE DEI SONDAGGI -->

<?php
session_start();
// if (!isset($_SESSION['loggedU']) || $_SESSION['loggedU'] !== true) {
//     //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
//     header('Location: form_login_user.php');
//     exit();
// }

// // Connetto il DB
require_once('pdo.php');

try {
    if (isset($_SESSION['loggedPremium'])) {

        $mail = $_SESSION['email'];

        // Estraggo i dati dei sondaggi a cui l'utente è stato invitato per mostrarli nelle cards
        $sondaggiCreati = $pdo->prepare("CALL mostraSondaggiCreatiUser('$mail')");
        $sondaggiCreati->execute();

    } else {
        $codFis = $_SESSION['codFiscale'];

        // Estraggo i dati dei sondaggi a cui l'utente è stato invitato per mostrarli nelle cards
        $sondaggiCreati = $pdo->prepare("CALL mostraSondaggiCreatiAzienda('$codFis')");
        $sondaggiCreati->execute();
    }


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
                    <img src="../img/questions.png" alt="Logo di Your Survey" width="50" height="50"
                        class="d-inline-block align-text-top">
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
            } else if (isset($_SESSION['loggedA'])) {
                echo '<a class="btn my-2 mx-2" href="form_homePageAzienda.php">Home</a>';
            } else {
                echo '<a class="btn my-2 mx-2" href="form_homePageUser.php">Home</a>';
            }
            ?>
        </div>
        <hr>

        <h1 class="text-center">Statistiche dei Sondaggi</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Questa è la pagina in cui puoi visualizzare i premi da
            te conseguiti,
            i premi disponibili e le classifiche di Your Survey</p><br>

    </header>


    <main>

        <div>
            <p><b>Statistiche</b></p>
            <p>Visualizza tutte le statistiche dei sondaggi di Your Survey</p>
        </div>


        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php
            while ($res_sondaggio = $sondaggiCreati->fetch()) {

                echo '
                    <div class="col">
                        <div class="card text-center">
                            <div class="card-body" style="height: 10rem;">
                                <h5 class="card-title">' . $res_sondaggio['titolo'] . '</h5>';

                if ($res_sondaggio['stato'] === "APERTO") {
                    echo ' <h6 class="card-subtitle mb-2 text-muted">Stato : ' . $res_sondaggio['stato'] . '</h6> ';
                } else {
                    echo ' <h6 class="card-subtitle mb-2 text-muted">Stato : ' . $res_sondaggio['stato'] . '</h6> ';
                }
                echo ' <p class="card-text">Data di chiusura : ' . $res_sondaggio['dataChiusura'] . '</p>
                                <p class="card-text">Dominio : ' . $res_sondaggio['parolaChiaveDominio'] . '</p>
                            </div>
                            <div class="card-footer"> ';
                if (isset($_SESSION['loggedPremium'])) {
                    echo ' <small><a href="form_statsSondaggioUtente.php?codice=' . $res_sondaggio['codice'] . '" style="color: #9900CC;">Vai al sondaggio</a></small>';
                } else {
                    echo '<small><a href="form_statsSondaggioAzienda.php?codice=' . $res_sondaggio['codice'] . '" style="color: #9900CC;">Vai al sondaggio</a></small>';

                }
                echo '</div>
                        </div>
                    </div>';
            }
            ?>
        </div>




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