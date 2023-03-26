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

    // Estraggo i dati dei domini a cui l'utente non è interessato per mostrarli all'utente nella lista
    $sql_domini = "SELECT parolaChiave FROM DOMINIO WHERE parolaChiave NOT IN (SELECT parolaChiaveDominio FROM INTERESSE WHERE (emailUtente = '$mail'))";
    $res_domini = $pdo->prepare($sql_domini);
    $res_domini->execute();

    // Estraggo i dati dei domini di interesse dell'utente che ha fatto il login per mostrarglieli
    $sql_interessi = "SELECT * FROM DOMINIO, INTERESSE WHERE parolaChiave = parolaChiaveDominio AND emailUtente = '$mail'";
    $res_interessi = $pdo->prepare($sql_interessi);
    $res_interessi->execute();

    // Estraggo i dati dei sondaggi a cui l'utente è stato invitato per mostrarli nelle cards
    $procedure_inviti = $pdo->prepare("CALL mostraSondaggiInviti('$mail')");
    $procedure_inviti->execute();
} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}

?>

<!-- HOMEPAGE DELL'UTENTE NORMALE 
     - Dati utente normale
-->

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
        </nav>

        <h1 class="text-center">Benvenuto in Your Survey</h1>
        <hr>
        <p class="container text-center" style="max-width: 800px">Questa è la tua home page, seleziona il sondaggio a
            cui vuoi rispondere
            scegliendolo tra la lista degli inviti</p><br>

    </header>


    <main>

        <div>
            <div class="container">
                <div class="row align-items-start">
                    <!-- Riassunto dati Utente -->
                    <div class="col">
                        <b>
                            <h4 class="text-center">I tuoi dati</h4>
                        </b><br>
                        <p>
                            <?php
                            echo ("<b><p>Nome: " . $_SESSION['nome'] . "</p></b>");
                            echo ("<b><p>Cognome: " . $_SESSION['cognome'] . "</p></b>");
                            echo ("<b><p>Email: " . $_SESSION['email'] . "</p></b>");
                            echo ("<b><p>Punti Bonus: " . $_SESSION['totaleBonus'] . "</p></b>");
                            ?>
                        </p>
                    </div>
                    <!-- Visualizza Statistiche Sondaggi -->
                    <div class="col text-center">
                        <b>
                            <h4 class="text-center">Statistiche Sondaggi</h4>
                        </b>
                        <p>
                            <br><br>
                            <img src="../img/bar-graph.png" alt="Immagine di una statistica" width="100"
                                height="100"><br>
                            <a class="btn my-4" href=".php">Statistiche</a>
                        </p>
                    </div>
                    <!-- Abbonamento a utente premium -->
                    <div class="col">
                        <div class="text-center">
                            <b>
                                <h4>Diventa utente premium</h4>
                            </b>

                            <small>Crea nuovi sondaggi e invita tutte le persone che vuoi a prenderne parte!</small>
                        </div>

                        <form action="homePageUser.php" id="nuovoPremium" method="POST"></form>
                        <div class="container text-center">

                            <label for="titolareCarta" style="font-size:12px">Titolare Carta</label><br>
                            <input type="text" name="titolareCarta" id="titolareCarta"
                                placeholder="Inserisci il tuo nome e cognome" style="width: 300px;" required><br>

                            <label for="numCarta" style="font-size:12px">Numero di Carta</label><br>
                            <input type="text" name="numCarta" id="numCarta" placeholder="0000 0000 0000 0000"
                                style="width: 300px;" required><br>

                            <label for="titolareCarta" style="font-size:12px">Conferma la tua Email</label><br>

                            <?php
                            echo '
                                    <input type="text" name="mail" id="mail" style="width: 300px;" value="' . $_SESSION['email'] . '" form="nuovoPremium" readonly><br>
                                ';
                            ?>
                            <b><label>50€ / anno</label></b>

                            <input class="btn my-2 mx-3" type="submit" name="creaAbbonamento" value="ABBONATI"
                                form="nuovoPremium">
                        </div>


                    </div>
                </div>
            </div>
        </div>



        <!-- Bottoni -->
        <div class="container text-center">
            <a class="btn my-2" href="logout.php">Logout</a>
        </div>



        <hr>
        <form action="homePageUser.php" id="dominioInteresse" method="POST"></form>

        <div>
            <!-- Sezione Domini di Interesse -->
            <h5><b>I Miei Interessi</b></h5><br>
            <p>Seleziona i domini che preferisci per ricevere inviti di partecipazione a sondaggi di tuo interesse!</p>

            <?php
            echo '
                <input type="text" name="mail" id="mail" style="width: 300px;" value="' . $_SESSION['email'] . '" form="dominioInteresse" hidden><br>
                ';
            ?>

            <div class="row align-items-start">
                <div class="col">
                    <p><b>Domini disponibili</b><br>Seleziona i domini dei sondaggi a cui ti piacerebbe partecipare per
                        ricevere inviti di partecipazione che rispecchino i tuoi gusti</p>
                    <div>
                        <ul class="list-group">
                            <?php
                            //Prendo i domini da $res_domini (estratto con query iniziale)
                            while ($domini = $res_domini->fetch()) {
                                echo ' 
                                        <li class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" form="dominioInteresse" name="dominioSelezionato[]" value=' . $domini['parolaChiave'] . '></input>
                                            <label class="form-check-label" for="checkbox" form="dominioInteresse">' . $domini['parolaChiave'] . '</label>
                                        </li>
                                    ';
                            }
                            ?>
                        </ul>
                    </div><br>
                    <input class="btn my-2 mx-3" type="submit" name="confermaInteressiBtn" value="Conferma Interessi"
                        form="dominioInteresse"><br><br>
                </div>

                <div class="col">
                    <p><b>I miei interessi preferiti</b><br>Seleziona i domini dei sondaggi che non ti interessano più,
                        ricordati di selezionare nuovi interessi dalla colonna a sinistra!</p>
                    <div>
                        <ul class="list-group">
                            <?php
                            //Prendo i domini da $res_domini (estratto con query iniziale)
                            while ($interessi = $res_interessi->fetch()) {
                                echo ' 
                                        <li class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" form="dominioInteresse" name="interesseSelezionato[]" value=' . $interessi['parolaChiave'] . '></input>
                                            <label class="form-check-label" for="checkbox" form="dominioInteresse">' . $interessi['parolaChiave'] . '</label>
                                        </li>
                                    ';
                            }
                            ?>
                        </ul>
                    </div><br>
                    <input class="btn my-2 mx-3" type="submit" name="eliminaInteressiBtn" value="Elimina Interessi"
                        form="dominioInteresse"><br><br>
                </div>

            </div>
        </div>



        <hr>
        <div>
            <h5><b>Lista degli inviti</b></h5><br>
            <p>Nell'area sottostante puoi trovare la lista dei sondaggi a cui sei stato invitato a partecipare. <br>
                Puoi accettare l'invito di partecipazione cliccando sul link "Vai al sondaggio", o rifiutarlo cliccando
                l'apposito bottone</p>
        </div><br>



        <form action="homePageUser.php" id="inviti" method="POST">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $counter = 0;
                while ($res_inviti = $procedure_inviti->fetch()) {
                    echo '
                        <div class="col">
                            <div class="card text-center">
                                <div class="card-body" style="height: 10rem;">
                                    <h5 class="card-title">' . $res_inviti['titolo'] . '</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">' . $res_inviti['parolaChiave'] . '</h6>
                                    <p class="card-text">' . $res_inviti['descrizione'] . '</p>
                                    <input type="hidden" name="sondaggioRifiutato[]" value="' . $res_inviti['codice'] . '">
                                    <input type="hidden" name="codiceSondaggio[]" value="' . $counter . '">
                                </div>
                                <div class="card-footer"> 
                                    <button class="btn my-2" type="submit" name="rifiutaInvitoBtn" value="' . $counter . '">Rifiuta invito</button><br>
                                    <small><a href="form_compilaSondaggio.php?codice=' . $res_inviti['codice'] . '" style="color: #9900CC;">Vai al sondaggio</a></small>
                                </div>
                            </div>
                        </div>';
                    $counter++;
                }
                ?>
            </div>
        </form>


        <!-- <form action="homePageUser.php" id="inviti" method="POST"> -->
        <!-- Container per contenere le diverse card con i sondaggi per cui l'utente ha ricevuto l'invito -->
        <!-- <div class="row row-cols-1 row-cols-md-3 g-4"> -->

        <?php
        // $counter = 0;
        // // Prendo i dati dei sondaggi a cui l'utente è stato invitato (estratto con query iniziale)
        // while ($res_inviti = $procedure_inviti->fetch()) {
        //     // Inserisco ogni sondaggio in una card che viene posizionata all'interno delle 3 colonne del container di cards
        //     echo '
        //         <div class="col">
        //             <div class="card text-center">
        //                 <div class="card-body" style="height: 10rem;">
        //                     <h5 class="card-title">' . $res_inviti['titolo'] . '</h5>
        //                     <h6 class="card-subtitle mb-2 text-muted">' . $res_inviti['parolaChiave'] . '</h6>
        //                     <p class="card-text">' . $res_inviti['descrizione'] . '</p>
        //                     <input name="sondaggioRifiutato[]" value="' . $res_inviti['codice'] . '" hidden></input> 
        //                     <input name="codiceSondaggio[]" value="' . $counter . '" hidden></input>
        //                 </div>
        //                 <div class="card-footer"> 
        //                     <input class="btn my-2" type="submit" name="rifiutaInvitoBtn" value="Rifiuta invito"><br>
        //                     <small><a href="form_compilaSondaggio.php?codice=' . $res_inviti['codice'] . '" style="color: #9900CC;">Vai al sondaggio</a></small>
        //                 </div>
        //             </div>
        //         </div>';
        //     $counter++;
        // }
        ?>
        <!-- 
            </div>
        </form> -->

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