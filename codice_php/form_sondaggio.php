<?php

require_once('pdo.php');

try {

    $sql = "SELECT * FROM Domanda";
    $res = $pdo->prepare($sql);
    $res->execute();

    if (isset($_GET['editId'])) {
        $sqlEdit = "SELECT * FROM Domanda WHERE id = " . $_GET['editId'];

        $resEdit = $pdo->prepare($sqlEdit);
        $resEdit->execute();
        $rowEdit = $resEdit->fetch();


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

    }


    if (isset($_POST['tipoRisposta'])) {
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
        th,
        td {
            border: solid;
            width: 500px;
        }
    </style>
</head>


<body>


    <form action="sondaggio.php" method="post" id="fuori"></form>

    <!-- Nome sondaggio -->
    <label for="nomeSondaggio">Nome Sondaggio</label>
    <input type="text" id="nomeSondaggio" name="nomeSodaggio" placeholder="Inserire il nome del sondaggio" required
        form="fuori">
    <br><br>


    <!-- Domanda da fare -->
    <label for="testo">Domanda : </label>
    <?php if (isset($_GET['editId'])) { ?>
        <input type="text" name="testo" id="testo" value='<?php echo $rowEdit['testo'] ?>' form="fuori"><br><br>
    <?php } else { ?>
        <input type="text" name="testo" id="testo" placeholder="Inserire la domanda" required form="fuori"><br><br>
    <?php } ?>


    <!-- Buttoni radio per selezionare tipo di risposta [aperta/chiusa] -->
    <div>
        <form action="form_sondaggio.php" method="post" id="dentro"></form>
        <p>Scegliere il tipo di risposta :</p>

        <input type="radio" id="risposta_aperta" name="tipoRisposta" value="aperta" form="dentro">
        <label for="risposta_aperta">Risposta aperta</label>

        <input type="radio" id="risposa_chiusa" name="tipoRisposta" value="chiusa" form="dentro">
        <label for="risposta_chiusa">Risposta chiusa</label>

        <input type="submit" value="Tipo" id="submitRisposta" form="dentro">
        <br><br><br>

    </div>


    <?php if ($tipo == 'aperta') { ?>

        <!-- varie risposte -->
        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta1" id="risposta1" value='<?php echo $rowRisposta1['testo'] ?> '
                form="fuori"><br><br>
        <?php } else { ?>
            <input type="text" name="risposta1" id="risposta1" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta2" id="risposta2" value='<?php echo $rowRisposta2['testo'] ?> '
                form="fuori"><br><br>
        <?php } else { ?>
            <input type="text" name="risposta2" id="risposta2" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta3" id="risposta3" value='<?php echo $rowRisposta3['testo'] ?> '
                form="fuori"><br><br>
        <?php } else { ?>
            <input type="text" name="risposta3" id="risposta3" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta4" id="risposta4" value='<?php echo $rowRisposta4['testo'] ?> '
                form="fuori"><br><br>
        <?php } else { ?>
            <input type="text" name="risposta4" id="risposta4" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>



    <?php } else if ($tipo == 'chiusa') { ?>

            <textarea type="text" name="rispostaChiusa" id="rispostaChiusa" placeholder="Inserire risposta"
                form="fuori"></textarea><br><br><br>


    <?php } else { ?>
        <?php echo $tipo; ?>

            <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta1" id="risposta1" value='<?php echo $rowRisposta1['testo'] ?>'
                    form="fuori"><br><br>
        <?php } else { ?>
                <input type="text" name="risposta1" id="risposta1" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


            <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta2" id="risposta2" value='<?php echo $rowRisposta2['testo'] ?>'
                    form="fuori"><br><br>
        <?php } else { ?>
                <input type="text" name="risposta2" id="risposta2" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


            <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta3" id="risposta3" value='<?php echo $rowRisposta3['testo'] ?>'
                    form="fuori"><br><br>
        <?php } else { ?>
                <input type="text" name="risposta3" id="risposta3" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>


            <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
                <input type="text" name="risposta4" id="risposta4" value='<?php echo $rowRisposta4['testo'] ?>'
                    form="fuori"><br><br>
        <?php } else { ?>
                <input type="text" name="risposta4" id="risposta4" placeholder="Inserire risposta" required form="fuori"><br><br>
        <?php } ?>

    <?php } ?>

    <br> <br> <br>




    <!--Bottone per aggiungere le domande -->
    <input type="submit" value="Aggiungi domanda" form="fuori">















    <!-- Tabella per vedere la lista delle domande -->
    <div class="container">
        <div class="card-header">
            <h2 class="display text-center">Domande sondaggio</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <tr>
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
                                            <form action="boh.php" method="post">
                                                <button class="btn_edit"><a
                                                        href="boh.php?editId=' . $id . '">Edit</a></button>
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