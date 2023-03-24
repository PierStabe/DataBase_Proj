<?php
require_once('pdo.php');


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <script type="text/javascript" src="script.js"></script>


</head>

<body>

    <div class="domanda">
        <b><label for="testoDomanda">Domanda:</label></b>
        <input type="text" name="testoDomanda[]" required form="invio">

        <b><label for="image">Image : </label></b>
        <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png" form="invio"><br><br>


        <label for="punteggioDomanda">Punteggio:</label>
        <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0 placeholder="Inserire punteggio"
            min=0 max=10 form="invio"> <br><br>

        <b><label for="tipoRisposta">Tipo di risposta:</label></b>
        <select name="tipoRisposta[]" onchange="mostraOpzioni(this)" form="invio">
            <option value="chiusa">Chiusa</option>
            <option value="aperta">Aperta</option>
        </select><br><br>


        <div class="opzioni-risposta">
            <b><label for="opzioni-risposta">Opzioni di risposta:</label></b><br><br>

            <input type="radio" disabled></input>
            <input type="text" name="opzione1[]" id="opzione1" placeholder="opzione 1" required form="invio"><br><br>

            <input type="radio" disabled></input>
            <input type="text" name="opzione2[]" id="opzione2" placeholder="opzione 2" required form="invio"><br><br>

            <input type="radio" disabled></input>
            <input type="text" name="opzione3[]" id="opzione3" placeholder="opzione 3" required form="invio"><br><br>

            <input type="radio" disabled></input>
            <input type="text" name="opzione4[]" id="opzione4" placeholder="opzione 4" required form="invio"><br><br>
        </div>


        <div class="testo-risposta" style="display:none">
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

    <form action="nuovo.php" id="invio" method="post">
        <div class="container text-center" style="max-width: 700px;">
            <button class="btn my-4" type="submit">CREA SONDAGGIO</button>
        </div>
    </form>


</body>

</html>