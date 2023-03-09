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

<body class="bg-dark">

    <form action="sondaggio.php" method="post">

        <label for="nomeSondaggio">Nome Sondaggio</label>
        <input type="text" id="nomeSondaggio" name="nomeSodaggio" placeholder="Inserire il nome del sondaggio" required>
        <br><br>


        <label for="testo">Domanda : </label>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="testo" id="testo" value='<?php echo $rowEdit['testo'] ?>'><br><br>
        <?php } else { ?>
            <input type="text" name="testo" id="testo" placeholder="Inserire la domanda" required><br><br>
        <?php } ?>




        <div>
            <form action="form_sondaggio.php" method="post">
                <p>Scegliere il tipo di risposta :</p>
                <input type="radio" id="risposta_aperta" name="tipo_risposta" value="aperta">
                <label for="risposta_aperta">Risposta aperta</label>
                <input type="radio" id="risposa_chiusa" name="tipo_risposta" value="chiusa">
                <label for="risposta_chiusa">Risposta chiusa</label><br><br><br>
            </form>
        </div>




        <?php if(isset($_POST['tipo_risposta'])) { 
                $tipo = $_POST['tipo_risposta'];
                if($tipo = 'aperta'){
            ?>

        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta1" id="risposta1" value='<?php echo $rowRisposta1['testo'] ?> '><br><br>
        <?php } else { ?>
            <input type="text" name="risposta1" id="risposta1" placeholder="Inserire risposta" required><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta2" id="risposta2" value='<?php echo $rowRisposta2['testo'] ?> '><br><br>
        <?php } else { ?>
            <input type="text" name="risposta2" id="risposta2" placeholder="Inserire risposta" required><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta3" id="risposta3" value='<?php echo $rowRisposta3['testo'] ?> '><br><br>
        <?php } else { ?>
            <input type="text" name="risposta3" id="risposta3" placeholder="Inserire risposta" required><br><br>
        <?php } ?>


        <input type="radio" name="risposta" disabled>
        <?php if (isset($_GET['editId'])) { ?>
            <input type="text" name="risposta4" id="risposta4" value='<?php echo $rowRisposta4['testo'] ?> '><br><br>
        <?php } else { ?>
            <input type="text" name="risposta4" id="risposta4" placeholder="Inserire risposta" required><br><br>
        <?php } ?>

            <?php } else { echo 'ok'; } } ?> 

            

        <input type="submit" value="Aggiungi domanda">
    </form>


    <div class="container">
        <div class="row mt-5">
            <div class="col">
                <div class="card">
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
            </div>
        </div>
    </div>
</body>

</html>