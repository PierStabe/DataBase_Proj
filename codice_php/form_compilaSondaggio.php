<?php

session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
    header('Location: form_login_user.php');
    exit();
}

$codice = $_GET["codice"]; // Con il metodo GET prelevo dal link il parametro del sondaggio passato (il codice relativo allo specifico sondaggio)

// Connetto il DB
require_once('pdo.php');

// Estraggo i dati del sondaggio per mostrarli all'utente
try {

    $sql_sondaggio = "SELECT * FROM SONDAGGIO, DOMINIO WHERE parolaChiave = parolaChiaveDominio AND codice = $codice";
    $res_sondaggio = $pdo->prepare($sql_sondaggio);
    $res_sondaggio->execute();

    $dati_sondaggio = $res_sondaggio->fetch();
    $titolo = $dati_sondaggio['titolo'];
    $dominio = $dati_sondaggio['parolaChiaveDominio'];
    $descrizione = $dati_sondaggio['descrizione'];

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
            border: 1px solid #222;
            border-radius: 10px;
            text-decoration: none;
            font-family: 'Noto Sans', sans-serif;
            font-size: 13px;
            cursor: pointer;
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
        </nav>

        <h2 class="text-center">Dai la tua opinione compilando il sondaggio</h2>
        <hr>

    </header>


    <main>

        <form>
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
            <br> 
            <div class="card container" style="width: 50rem;">
                <div class="card-body">
                    <p class="card-text">Domanda</p>
                    <p class="card-text">Risposte</p>

                </div>
            </div>


            <!-- Bottoni -->
            <div class="container text-center">
                <a class="btn my-4" href=".php">Invia</a>
            </div>

        </form>

    </main>

</body>

</html>