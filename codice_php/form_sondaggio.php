<?php

require_once('pdo.php');

try {

    //Selezioniamo tutte le righe della tabella DOMANDA, per inserirle nella tabella
    $sql = "SELECT * FROM Domanda";
    $res = $pdo->prepare($sql);
    $res->execute();



    if (isset($_GET['editId'])) { // --> Se viene cliccato il bottone modifica 

        $sqlEdit = "SELECT * FROM Domanda WHERE id = " . $_GET['editId']; //prendiamo i dati relativi alla domanda da modificare
        $resEdit = $pdo->prepare($sqlEdit);
        $resEdit->execute();
        $rowEdit = $resEdit->fetch();


        //controlliamo se la domanda ha risposta aperta o chiusa
        $contoDomAperta = "SELECT COUNT(*) as contatore FROM CHIUSA WHERE idDomandaChiusa = " . $_GET['editId'];
        $resDC = $pdo->prepare($contoDomAperta);
        $resDC->execute();
        $rowDC = $resDC->fetch();

        if ($rowDC['contatore'] == 1) { // --> l'id da mofiicare è presente nella tabella di domande chiuse
            $tipo = 'chiusa';

            $sqlRisposta1 = "SELECT testo FROM Opzione WHERE numero = 1 AND idDomandaChiusa = " . $_GET['editId'];
            $resR1 = $pdo->prepare($sqlRisposta1);
            $resR1->execute();
            $rowRisposta1 = $resR1->fetch();

            $sqlRisposta2 = "SELECT testo FROM Opzione WHERE numero = 2 AND idDomandaChiusa = " . $_GET['editId'];
            $resR2 = $pdo->prepare($sqlRisposta2);
            $resR2->execute();
            $rowRisposta2 = $resR2->fetch();

            $sqlRisposta3 = "SELECT testo FROM Opzione WHERE numero = 3 AND idDomandaChiusa = " . $_GET['editId'];
            $resR3 = $pdo->prepare($sqlRisposta3);
            $resR3->execute();
            $rowRisposta3 = $resR3->fetch();

            $sqlRisposta4 = "SELECT testo FROM Opzione WHERE numero = 4 AND idDomandaChiusa = " . $_GET['editId'];
            $resR4 = $pdo->prepare($sqlRisposta4);
            $resR4->execute();
            $rowRisposta4 = $resR4->fetch();

        } else {
            $tipo = 'aperta';
        }



    }


    if (isset($_POST['tipoRisposta'])) { // --> viene selezionato il tipo di risposta
        $tipo = $_POST['tipoRisposta'];
    }



} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Sondaggio</title>


    <style>
        table,
        td,
        th {
            border-style: solid;
            width: 500px;
        }
    </style>
</head>


<body>


    <form action="sondaggio.php" method="post" id="update"></form>  <!-- form per prendere i dati da fare l'update -->

    <form action="sondaggio.php" method="post" id="insert"></form>   <!-- form per prendere i dati da fare l'insert -->


    <!-- Nome sondaggio -->
    <label for="nomeSondaggio">Nome Sondaggio</label>
    <input type="text" id="nomeSondaggio" name="nomeSodaggio" placeholder="Inserire il nome del sondaggio" required
        form="insert">
    <br><br>


    <!-- Domanda da fare -->
    <label for="testo">Domanda : </label>

    <?php if (isset($_GET['editId'])) { ?>

        <input type="hidden" name="idDomanda" value="<?php echo $_GET['editId']; ?>" form="update">
        <input type="hidden" name="tipoRisposta" value="<?php echo $tipo; ?>" form="update">

        <input type="text" name="testoDomandaUpd" id="testoDomandaUpd" value='<?php echo $rowEdit['testo'] ?>'
            form="update"><br><br>

    <?php } else { ?>
        <input type="text" name="testoDomanda" id="testoDomanda" placeholder="Inserire la domanda" required
            form="insert"><br><br>
    <?php } ?>




    <div>
        <?php if ($tipo == 'chiusa') { ?>

            <!-- Bottoni radio per selezionare tipo di risposta [aperta/chiusa] -->
            <div>
                <form action="form_sondaggio.php" method="POST" id="dentro"></form>
                <p>Scegliere il tipo di risposta :</p>

                <input type="radio" id="risposta_aperta" name="tipoRisposta" value="aperta" form="dentro">
                <label for="risposta_aperta">Risposta aperta</label>

                <input type="radio" id="risposa_chiusa" name="tipoRisposta" value="chiusa" form="dentro" checked>
                <label for="risposta_chiusa">Risposta chiusa</label>

                <input type="submit" value="Tipo" id="submitRisposta" form="dentro">
                <br><br><br>

            </div>


            <!-- riga nascosta che mi passerà il tipo di risposta in php -->
            <input type="hidden" name="tipoRisposta" value="<?php echo $tipo; ?>" form="insert">


            <!-- varie risposte -->

            <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>

                <input type="text" name="risposta1Upd" id="risposta1Upd" value='<?php echo $rowRisposta1['testo'] ?> '
                    form="update"><br><br>
            <?php } else { ?>
                <input type="text" name="risposta1" id="risposta1" placeholder="Inserire risposta" required
                    form="insert"><br><br>
            <?php } ?>


            <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta2Upd" id="risposta2Upd" value='<?php echo $rowRisposta2['testo'] ?> '
                    form="update"><br><br>
            <?php } else { ?>
                <input type="text" name="risposta2" id="risposta2" placeholder="Inserire risposta" required
                    form="insert"><br><br>
            <?php } ?>


            <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta3Upd" id="risposta3Upd" value='<?php echo $rowRisposta3['testo'] ?> '
                    form="update"><br><br>
            <?php } else { ?>
                <input type="text" name="risposta3" id="risposta3" placeholder="Inserire risposta" required
                    form="insert"><br><br>
            <?php } ?>


            <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta4Upd" id="risposta4Upd" value='<?php echo $rowRisposta4['testo'] ?> '
                    form="update"><br><br>
            <?php } else { ?>
                <input type="text" name="risposta4" id="risposta4" placeholder="Inserire risposta" required
                    form="insert"><br><br>
            <?php } ?>



        <?php } else if ($tipo == 'aperta') { ?>

                <div>
                    <form action="form_sondaggio.php" method="POST" id="dentro"></form>
                    <p>Scegliere il tipo di risposta :</p>

                    <input type="radio" id="risposta_aperta" name="tipoRisposta" value="aperta" form="dentro" checked>
                    <label for="risposta_aperta">Risposta aperta</label>

                    <input type="radio" id="risposa_chiusa" name="tipoRisposta" value="chiusa" form="dentro">
                    <label for="risposta_chiusa">Risposta chiusa</label>

                    <input type="submit" value="Tipo" id="submitRisposta" form="dentro">
                    <br><br><br>

                </div>


                <input type="hidden" name="tipoRisposta" value="<?php echo $tipo; ?>" form="insert">

                <textarea type="text" name="rispostaAperta" id="rispostaAperta" placeholder="Inserire risposta" form="insert"
                    disabled></textarea><br><br><br>


        <?php } else { ?>


                <!-- Bottoni radio per selezionare tipo di risposta [aperta/chiusa] -->
                <div>
                    <form action="form_sondaggio.php" method="POST" id="dentro"></form>
                    <p>Scegliere il tipo di risposta :</p>

                    <input type="radio" id="risposta_aperta" name="tipoRisposta" value="aperta" form="dentro">
                    <label for="risposta_aperta">Risposta aperta</label>

                    <input type="radio" id="risposa_chiusa" name="tipoRisposta" value="chiusa" form="dentro" checked>
                    <label for="risposta_chiusa">Risposta chiusa</label>

                    <input type="submit" value="Tipo" id="submitRisposta" form="dentro">
                    <br><br><br>

                </div>

                <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                    <input type="text" name="risposta1Upd" id="risposta1Upd" value='<?php echo $rowRisposta1['testo'] ?>'
                        form="update"><br><br>
            <?php } else { ?>
                    <input type="text" name="risposta1" id="risposta1" placeholder="Inserire risposta" required
                        form="insert"><br><br>
            <?php } ?>


                <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                    <input type="text" name="risposta2Upd" id="risposta2Upd" value='<?php echo $rowRisposta2['testo'] ?>'
                        form="update"><br><br>
            <?php } else { ?>
                    <input type="text" name="risposta2" id="risposta2" placeholder="Inserire risposta" required
                        form="insert"><br><br>
            <?php } ?>


                <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                    <input type="text" name="risposta3Upd" id="risposta3Upd" value='<?php echo $rowRisposta3['testo'] ?>'
                        form="update"><br><br>
            <?php } else { ?>
                    <input type="text" name="risposta3" id="risposta3" placeholder="Inserire risposta" required
                        form="insert"><br><br>
            <?php } ?>


                <input type="radio" name="risposta" disabled>
            <?php if (isset($_GET['editId'])) { ?>
                    <input type="text" name="risposta4Upd" id="risposta4Upd" value='<?php echo $rowRisposta4['testo'] ?>'
                        form="update"><br><br>
            <?php } else { ?>
                    <input type="text" name="risposta4" id="risposta4" placeholder="Inserire risposta" required
                        form="insert"><br><br>
            <?php } ?>

        <?php } ?>
    </div>
    <br> <br> <br>



    <div>
        <?php if (isset($_GET['editId'])) { ?> <!-- Bottone modifica domanda  -->
            <input type="submit" value="Modifica domanda" form="update">
        <?php } else { ?> <!--Bottone per aggiungere le domande -->
            <input type="submit" value="Aggiungi domanda" form="insert">
        <?php } ?>

    </div>








    <!-- Tabella per vedere la lista delle domande -->
    <div class="container">
        <div class="card-header">
            <h2 class="display text-center">Domande sondaggio</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <tr class="th">
                    <th>id</th>
                    <th>testo</th>
                    <th>foto</th>
                    <th>punteggio</th>
                </tr>

                <tr>
                    <?php
                    while ($row = $res->fetch()) {
                        $id = $row['id'];
                        $testo = $row['testo'];
                        $foto = $row['foto'];
                        $punteggio = $row['punteggio'];

                        echo '
                                        <td> ' . $id . ' </td>
                                        <td> ' . $testo . ' </td>
                                        <td> ' . $foto . ' </td>
                                        <td> ' . $punteggio . ' </td>
                                        <td>
                                            <form action="form_sondaggio.php" method="post">
                                                <button class="btn_edit"><a
                                                        href="form_sondaggio.php?editId=' . $id . '">Edit</a></button>
                                                <button class="btn_delete"><a 
                                                        href="sondaggio.php?delete=' . $id . '">Delete</a></button>
                                            </form>
                                        </td>
                            </tr>';
                    } ?>


            </table>
        </div>
    </div>

</body>


</head>