<?php

require_once('pdo.php');

try {
    $sql = "SELECT * FROM Domanda";

    $res = $pdo->prepare($sql);

    $res->execute();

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
    <title>Prova</title>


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
        <input type="text" name="testo" id="testo" placeholder="Inserire la domanda" required><br><br>


        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta1" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta2" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta3" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta4" placeholder="Inserire risposta"><br><br>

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
                                    ?>
                                    <td>
                                        <?php echo $row['id'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['testo'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['foto'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['punteggio'] ?>
                                    </td>
                                    <td>
                                        <form action='form_sondaggio.php' method="post">
                                            <button class="edit" name="btn1">Edit</a></button>
                                            <button class="delete" name="btn2">Delete</a></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                }
                                ?>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>