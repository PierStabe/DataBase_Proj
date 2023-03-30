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

    // Estraggo i premi vinti dall'utente
    $sql_premiVintiUser = $pdo->prepare("SELECT * FROM VINCITA, PREMIO WHERE emailUtente = '$mail' AND nome = nomePremio");
    $sql_premiVintiUser->execute();

    // Estraggo i premi disponibili sulla piattaforma
    $sql_premi = $pdo->prepare("SELECT * FROM PREMIO");
    $sql_premi->execute();

    // Estraggo gli utenti in base al campo totaleBonus per generare la classifica
    $sql_classifica = $pdo->prepare("SELECT email, totaleBonus FROM UTENTE ORDER BY totaleBonus DESC");
    $sql_classifica->execute();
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

        div.info {
		border: 1px solid black;
		height: 500px; 
		position: relative;
		width: 100%;
		margin: auto;
		overflow-y: scroll;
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

        <h1 class="text-center">Premi & Classifiche</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Questa è la pagina in cui puoi visualizzare i premi da te conseguiti,
            i premi disponibili e le classifiche di EFORM</p><br>

    </header>


    <main>

        <div class="text-center">
            <h4><b>I Miei Premi</b></h4>
            <p>Visualizza tutti i premi che hai conseguito nella tua esperienza su EFORM</p>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                while ($premiVintiUser = $sql_premiVintiUser->fetch()) {
                    echo '
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <div style="height: 10rem;">
                                        <p><img src="../foto/' . $premiVintiUser['foto'] . '" width="100" height="100" alt="Foto del premio" align="middle"></p>
                                        <hr>
                                    </div>
                                    <div style="height: 10rem;">
                                        <h5 class="card-title">' . $premiVintiUser['nome'] . '</h5>
                                        <p class="card-text">' . $premiVintiUser['descrizione'] . '</p>
                                    </div>
                                    <div class="card-footer"> 
                                        <p class="card-text">Punti necessari: ' . $premiVintiUser['minPunti'] . '</p>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
                ?>
            </div>
        </div>



        <br><br>
        <hr><br>
        <div class="text-center">
            <h4><b>Premi Disponibili</b></h4>
            <p>Ecco la lista dei premi che sono attualmente disponibili su EFORM</p>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                while ($premi = $sql_premi->fetch()) {
                    echo '
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <div style="height: 10rem;">
                                        <p><img src="../foto/' . $premi['foto'] . '" width="100" height="100" alt="Foto del premio" align="middle"></p>
                                        <hr>
                                    </div>
                                    <div style="height: 10rem;">
                                        <h5 class="card-title">' . $premi['nome'] . '</h5>
                                        <p class="card-text">' . $premi['descrizione'] . '</p>
                                    </div>
                                    <div class="card-footer"> 
                                        <p class="card-text">Punti necessari: ' . $premi['minPunti'] . '</p>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
                ?>
            </div>
        </div>



        <br><br>
        <hr><br>
        <div class="container text-center" style="max-width: 700px;">
            <h4><b>Classifica di EFORM</b></h4>
            <p>Ecco la classifica dei migliori utenti. Vinci nuovi premi e scala le posizioni della classifica rispondendo ai sondaggi nella tua home page!</p>

            <img src="../img/podium.png" alt="Foto di un podio" width="200" height="200">
            <br><br>

            <!-- Classifica -->
            <div class="info">
                <ol class="list-group list-group-numbered">
                <?php
                while ($classifica = $sql_classifica->fetch()) {
                    echo '
                        <li class="list-group-item">';

                        if ($classifica['email'] == $mail) {
                            echo '
                            <div class="ms-2 me-auto">
                                <p class="fw-bold" style="color: red"><b>' . $classifica['email'] . '</b></p>
                                <p>Punti raggiunti: ' . $classifica['totaleBonus'] . '</p>
                            </div>
                        </li>';
                        } else {
                            echo '
                            <div class="ms-2 me-auto">
                                <p class="fw-bold">' . $classifica['email'] . '</p>
                                <p>Punti raggiunti: ' . $classifica['totaleBonus'] . '</p>
                            </div>
                        </li>';
                        }
                        
                }
                ?>
                </ol>
            </div>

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