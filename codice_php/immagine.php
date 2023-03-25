<?php

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


</head>

<body>

    <div class="domanda">
        <b><label for="testoDomanda">Domanda:</label></b>
        <input type="text" name="testoDomanda[]" form="invio">

        <b><label for="image">Image : </label></b>
        <input type="file" name="image" id="image" form="invio"><br><br>


        <label for="punteggioDomanda">Punteggio:</label>
        <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0 placeholder="Inserire punteggio"
            min=0 max=10 form="invio"> <br><br>


        <form action="nuovo.php" id="invio" method="post" enctype="multipart/form-data"></form>
        <div class="container text-center" style="max-width: 700px;">
            <button class="btn my-4" name="upload" form="invio" type="submit">CREA SONDAGGIO</button>
        </div>


</body>

</html>