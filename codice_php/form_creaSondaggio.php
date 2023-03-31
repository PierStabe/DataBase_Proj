<?php

session_start();
if ((!isset($_SESSION['loggedPremium']) || $_SESSION['loggedPremium'] !== true) && (!isset($_SESSION['loggedA']) || $_SESSION['loggedA'] !== true)) {
    //Se nè l'utente nè l'azienda non sono settati o se hanno fatto il logout avviene il reindirizzato alla pagina di login
    header('Location: form_login_user.php');
    exit();
}

// Connetto il DB
require_once('pdo.php');

// Estraggo i domini già registrati e gli utenti per gli inviti
try {
    $res_domini = $pdo->prepare("SELECT parolaChiave FROM DOMINIO");
    $res_domini->execute();

    $res_utenti_invito = $pdo->prepare("SELECT email FROM UTENTE");
    $res_utenti_invito->execute();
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

    <title>EFORM</title>

    <!-- Importo il file javascript -->
    <script type="text/javascript" src="script.js"></script>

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
                    <img src="../img/questions.png" alt="Logo di EFORM" width="50" height="50"
                        class="d-inline-block align-text-top">
                    EFORM
                </a>
            </div>
        </nav><br>

        <!-- Bottoni -->
        <div class="container text-center">
            <?php
            //L'utente viene reindirizzato alla sua homepage in base al tipo di utente che è
            if (isset($_SESSION['loggedPremium'])) {
                echo '<a class="btn my-2 mx-2" href="form_homePagePremium.php">Home</a>';
            } else {
                echo '<a class="btn my-2 mx-2" href="form_homePageAzienda.php">Home</a>';
            }
            ?>
        </div>
        <hr>

        <h1 class="text-center">Creazione nuovo sondaggio</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Crea un nuovo sondaggio tramite il form proposto nella
            seguente pagina!<br>Una volta compilati i campi relativi agli attributi del sondaggio e dopo aver inserito
            tutte le domande con le relative risposte, premi il pulsante "CREA SONDAGGIO" collocato a fine pagina</p>

    </header>


    <main>

        <div class="container text-center" style="max-width: 700px;">

            <!-- Sezione relativa a attributi del sondaggio e inserimento delle domande e risposte del sondaggio -->
            <form action="creaSondaggio.php" method="post"><br>

                <b><label for="titoloSondaggio">Titolo</label></b><br>
                <input class="text-center" type="text" name="titoloSondaggio" id="titoloSondaggio" style="width: 500px;"
                    maxlength=20 required form="invio"><br><br>

                <b><label for="dataChiusura">Data di chiusura</label></b><br>
                <input class="text-center" type="date" name="dataChiusura" id="dataChiusura"
                    min="<?php echo date('Y-m-d', strtotime('+1 days')) ?>" style="width: 500px;" required 
                    form="invio"><br><br>

                <b><label for="maxUtenti">Numero massimo di partecipanti</label></b><br>
                <input class="text-center" type="number" name="maxUtenti" id="maxUtenti" value=1 min=1 max=20
                    style="width: 500px;" required form="invio"><br><br>

                <b><label for="dominio">Dominio</label></b><br>
                <select class="text-center" name="dominio" id="dominio" style="width: 500px;" form="invio">
                    <?php
                    while ($dominio = $res_domini->fetch()) {
                        echo '<option value="' . $dominio['parolaChiave'] . '">' . $dominio['parolaChiave'] . '</option>';
                    }
                    ?>
                </select><br><br>


                <hr>
                <div>
                    <p>Una volta creata la struttura del sondaggio, Inserisci nel form seguente le domande che vuoi
                        aggiungere al tuo sondaggio!<br>
                        Puoi inserire domande a risposta chiusa o a risposta aperta e assegnare un punteggio a ciascuna
                        domanda</p>
                </div>



                <div class="domanda">
                    <b><label for="testoDomanda">Domanda:</label></b><br>
                    <input type="text" name="testoDomanda[]" maxlength=200 style="width: 500px;" maxlength=200 required
                        form="invio"><br><br>

                    <b><label for="punteggioDomanda">Punteggio</label></b>
                    <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                        placeholder="Inserire punteggio" min=0 max=10 form="invio"></input> <br><br>

                    <b><label for="foto">Foto</label></b>
                    <input type="file" name="foto[]" id="foto" form="invio"><br><br>

                    <b><label for="tipoRisposta">Tipo di risposta</label></b>
                    <select name="tipoRisposta[]" onchange="mostraOpzioni(this)" form="invio">
                        <option value="chiusa">Chiusa</option>
                        <option value="aperta">Aperta</option>
                    </select><br><br>


                    <div class="opzioni-risposta">
                        <b><label for="opzioni-risposta">Opzioni di risposta:</label></b><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione1[]" id="opzione1" placeholder="opzione 1" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione2[]" id="opzione2" placeholder="opzione 2" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione3[]" id="opzione3" placeholder="opzione 3" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione4[]" id="opzione4" placeholder="opzione 4" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>
                    </div>


                    <div class="testo-risposta" style="display:none">
                        <label for="maxCaratteri">Caratteri per risposta:</label>
                        <input type="number" name="maxCaratteri[]" min="0" max="300" value="300" style="width: 75px;"
                            form="invio"> <br><br>

                        <label for="risposta">Risposta:</label>
                        <textarea name="risposta[]" disabled></textarea>
                    </div>


                    <div class="col-md-3 mb-3 d-grid">
                        <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
                    </div>
                </div>
                <hr>


                <form id="domande-form">
                    <div id="domande-container"></div>
                    <button class="btn my-2" type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button><br>
                </form>

            </form>



            <!-- Template clonato alla pressione del pulsante "Aggiungi domanda", gestito nel file script.js -->
            <template id="domanda-template"><br>

                <div class="domanda">
                    <b><label for="testoDomanda">Domanda:</label></b><br>
                    <input type="text" name="testoDomanda[]" maxlength=200 style="width: 500px;" maxlength=200 required
                        form="invio"><br><br>

                    <b><label for="punteggioDomanda">Punteggio</label></b>
                    <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                        placeholder="Inserire punteggio" min=0 max=10 form="invio"> <br><br>

                    <b><label for="foto">Foto</label></b>
                    <input type="file" name="foto[]" id="foto" form="invio"><br><br>

                    <b><label for="tipoRisposta">Tipo di risposta</label></b>
                    <select name="tipoRisposta[]" onchange="mostraOpzioni(this)" form="invio">
                        <option value="chiusa">Chiusa</option>
                        <option value="aperta">Aperta</option>
                    </select><br><br>


                    <div class="opzioni-risposta">
                        <b><label for="opzioni-risposta">Opzioni di risposta:</label></b><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione1[]" id="opzione1" placeholder="opzione 1" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione2[]" id="opzione2" placeholder="opzione 2" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione3[]" id="opzione3" placeholder="opzione 3" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>

                        <input type="radio" disabled></input>
                        <input type="text" name="opzione4[]" id="opzione4" placeholder="opzione 4" style="width: 250px;"
                            maxlength=100 required form="invio"><br><br>
                    </div>


                    <div class="testo-risposta" style="display:none">
                        <label for="maxCaratteri">Caratteri per risposta:</label>
                        <input type="number" name="maxCaratteri[]" min="0" max="300" value="300" style="width: 75px;"
                            form="invio"> <br><br>


                        <label for="risposta">Risposta:</label>
                        <textarea name="risposta[]" disabled></textarea>
                    </div>


                    <div class="col-md-3 mb-3 d-grid">
                        <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
                    </div>
                </div>
                <hr>

            </template>

        </div>



        <!-- Lista degli utenti da invitare -->
        <div class="container text-center" style="max-width: 700px;">
            <hr><br>

            <h4>Lista degli Inviti</h4>
            </br><br>

            <!-- La generazione degli inviti è gestita in modo differente a seconda che il sondaggio venga creato da azienda o da utente -->
            <?php

            // Caso in cui il sondaggio viene creato da un utente:
            if (isset($_SESSION['loggedPremium'])) {

                echo '<p>Ecco la lista degli utenti registrati nel sistema!<br>Seleziona gli utenti a cui spedire l\'invito di partecipazione al tuo sondaggio
                    etichettando la relativa casella del checkbox accanto alle email</p><br>

                    <ul class="list-group">';

                //Prendo i dati dei sondaggi da $res_sondaggi (estratto con query iniziale)
                while ($utenti = $res_utenti_invito->fetch()) {
                    if (($utenti['email'] != $_SESSION['email'])) {
                        echo ' 
                        <li class="list-group-item">
                            <input class="form-check-input me-1" type="checkbox" form="invio" name="utenteInvitato[]" value=' . $utenti['email'] . '></input>
                            <label class="form-check-label" for="checkbox" form="invio">' . $utenti['email'] . '</label>
                        </li>
                        ';
                    }
                }
                echo '</ul><br><br><br>';
            }

            // Caso in cui il sondaggio viene creato da un azienda:
            else {
                echo '
                    <p>Non dimenticare di invitare gli utenti registrati nel sistema a partecipare al tuo nuovo sondaggio!<br>
                    Premi il pulsante sottostante e verrà generata automaticamente una lista di utenti a cui verrà spedito l\'invito. 
                    Gli utenti vengono selezionati in modo casuale.</p><br>

                    <div><button class="btn my-4" type="submit">Invita Utenti</button></div>
                    ';
            }

            ?>

        </div>


        <hr>
        <form action="creaSondaggio.php" id="invio" method="post" enctype="multipart/form-data">
            <div class="container text-center" style="max-width: 700px;">
                <button class="btn my-4" name="creaSondaggioBtn" type="submit">CREA SONDAGGIO</button>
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