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
    // // Estraggo i dati del sondaggio per mostrarli all'utente
    // $sql_sondaggio = "SELECT * FROM SONDAGGIO, DOMINIO WHERE parolaChiave = parolaChiaveDominio AND codice = $codice";
    // $res_sondaggio = $pdo->prepare($sql_sondaggio);
    // $res_sondaggio->execute();
    // $dati_sondaggio = $res_sondaggio->fetch();
    // $titolo = $dati_sondaggio['titolo'];
    // $dominio = $dati_sondaggio['parolaChiaveDominio'];
    // $descrizione = $dati_sondaggio['descrizione'];

    // // Prelevo le domande dal sondaggio selezionato
    // $sql_domande = "SELECT * FROM SONDAGGIO, DOMANDA, COMPOSIZIONE WHERE SONDAGGIO.codice = COMPOSIZIONE.codiceSondaggio AND COMPOSIZIONE.idDomanda = DOMANDA.id AND SONDAGGIO.codice = $codice";
    // $res_domande = $pdo->prepare($sql_domande);
    // $res_domande->execute();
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
            <a class="btn my-2 mx-2" href="form_homePageAdmin.php">Home</a>
        </div>
        <hr>

        <div class="text-center">
            <h2>Creazione Premio</h2>
            <hr>
            <p>Gentile admin, qui puoi creare nuovi fantastici premi da mettere in palio per gli utenti di Your Survey.<br>
                Sii generoso e crea numerosi premi per permettere agli utenti di scalare la classifica più velocemente!</p>
        </div><br>

    </header>


    <main>

        <form action='creazionePremio.php' id="nuovoPremio" method="POST" enctype="multipart/form-data">

            <div class="container text-center">

                <?php if (isset($_GET['error'])) { ?>
                    <i>
                        <p style="color:red">
                            <?php echo $_GET['error']; ?>
                        </p>
                    </i>
                <?php } ?>
                <br>

                <label for="nomePremio" style="width: 300px"><b>Nome Premio</b></label><br>
                <input class="text-center" type='text' name="nomePremio" id="nomePremio" placeholder="Inserisci un nuovo nome" style="width: 500px" required> <br><br>

                <label for="descrizione" style="width: 300px"><b>Descrizione</b></label><br>
                <textarea class="text-center" name="descrizione" id="descrizione" placeholder="Inserisci una descrizione per il nuovo premio" rows="4" cols="45" maxlength=199 style="width: 500px" required></textarea><br><br>

                <label for="punti" style="width: 300px"><b>Punti bonus necessari per vincerlo</b></label><br>
                <input class="text-center" type="number" id="punti" name="punti" min=1 style="width: 500px"><br><br>

                <label for="foto"><b>Foto</b></label><br>
                <input class="text-center" type="file" name="foto[]" id="foto"><br><br>

                <input class="btn my-2 mx-2" type="submit" name="creaPremio" value="Crea Premio" form="nuovoPremio">

            </div>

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