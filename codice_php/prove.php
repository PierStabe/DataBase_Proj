<?php

session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
    header('Location: form_login_user.php');
    exit();
}

// Connetto il DB
require_once('pdo.php');

// Estraggo i domini già registrati
try {

    $sql_dominio = "SELECT parolaChiave FROM DOMINIO";
    $res_domini = $pdo->prepare($sql_dominio);
    $res_domini->execute();
} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}

?>



<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <!-- Importo la libreria CSS di Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <title>Your Survey</title>

    <!-- Importo il file javascript -->
    <script type="text/javascript" src="script.js"></script>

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
                    <img src="../img/questions.png" alt="Logo di Your Survey" width="50" height="50"
                        class="d-inline-block align-text-top">
                    Your Survey
                </a>
            </div>
        </nav>

        <h1 class="text-center">Creazione nuovo sondaggio</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Crea un nuovo sondaggio tramite il form proposto nella
            seguente pagina!</p>

    </header>


    <main>

        <div class="container text-center" style="max-width: 700px;">
            <form class="attributiSondaggio" action="creaSondaggio.php" method="POST">

                <b><label for="titoloSondaggio">Titolo</label></b><br>
                <input type="text" name="titoloSondaggio" id="titoloSondaggio" style="width: 300px;" required><br><br>

                <b><label for="dataChiusura">Data di chiusura</label></b><br>
                <input type="date" name="dataChiusura" id="dataChiusura" style="width: 300px;"><br><br>

                <b><label for="maxUtenti">Numero massimo di partecipanti</label></b><br>
                <input type="number" name="maxUtenti" id="maxUtenti" min=1 max=20 style="width: 300px;"><br><br>

                <b><label for="parolaChiaveDominio">Dominio</label></b><br>
                <input list="dominio" id="parolaChiaveDominio" name="parolaChiaveDominio" style="width: 300px;">
                <datalist id="dominio">

                    <?php
                    // Prendo i dati dei sondaggi da $res_sondaggi (estratto con query iniziale)
                    while ($dominio = $res_domini->fetch()) {
                        echo '
                        <option value=' . $dominio['parolaChiave'] . '>
                        ';
                    }
                    ?>

                </datalist><br><br>

                <b><label for="descrizioneDominio">Descrizione breve del sondaggio</label></b><br>
                <textarea name="descrizioneDominio" id="descrizioneDominio" cols="60" rows="3"></textarea><br><br>

                <input class="btn" type="submit" value="Crea struttura"><br><br>

            </form>
        </div>


        <hr>


        <form action="creaSondaggio.php" method="post" id="invio">

            <div class="domanda">
                <label for="testoDomanda">Domanda:</label>
                <input type="text" name="testoDomanda[]" required form="invio">

                <label for="punteggioDomanda">Punteggio:</label>
                <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                    placeholder="Inserire punteggio" min=0 max=10 form="invio"> <br><br>


                <label for="tipo-risposta">Tipo di risposta:</label>
                <select name="tipo-risposta[]" onchange="mostraOpzioni(this)" form="invio">
                    <option value="chiusa">Chiusa</option>
                    <option value="aperta">Aperta</option>
                </select>


                <div class="opzioni-risposta">
                    <label for="opzioni-risposta">Opzioni di risposta:</label><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione1" placeholder="opzione 1" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione2" placeholder="opzione 2" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione3" placeholder="opzione 3" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione4" placeholder="opzione 4" required
                        form="invio"><br><br>
                </div>

                <div class="testo-risposta" style="display:none">
                    <label for="risposta">Risposta:</label>
                    <textarea name="risposta[]" disabled></textarea>
                </div>

                <div class="col-md-3 mb-3 d-grid">
                    <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
                </div>
            </div>

            <!-- <div id="domande-container">
                <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
                </div>

                <button type="submit" form="invio">Invia</button> -->


            <form id="domande-form">
                <div id="domande-container"></div>
                <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
                <button type="submit">Invia</button>
            </form>


        </form>


        <template id="domanda-template">

            
            <div class="domanda">
                <label for="testoDomanda">Domanda:</label>
                <input type="text" name="testoDomanda[]" required form="invio">

                <label for="punteggioDomanda">Punteggio:</label>
                <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                    placeholder="Inserire punteggio" min=0 max=10 form="invio"> <br><br>

                <label for="tipo-risposta">Tipo di risposta:</label>
                <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
                    <option value="chiusa">Chiusa</option>
                    <option value="aperta">Aperta</option>
                </select>




                <div class="opzioni-risposta">
                    <label for="opzioni-risposta">Opzioni di risposta:</label><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione1" placeholder="opzione 1" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione2" placeholder="opzione 2" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione3" placeholder="opzione 3" required
                        form="invio"><br><br>

                    <input type="radio" disabled></input>
                    <input type="text" name="opzione[]" class="opzione" id="opzione4" placeholder="opzione 4" required
                        form="invio"><br><br>
                </div>


                <div class="testo-risposta" style="display:none">
                    <label for="risposta">Risposta:</label>
                    <textarea name="risposta[]" disabled></textarea>
                </div>

                <div class="col-md-3 mb-3 d-grid">
                    <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
                </div>
            </div>

        </template>



    </main>

</body>

</html>