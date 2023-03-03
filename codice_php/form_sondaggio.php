<!--<?php /*
 session_start();
 if (!isset($_SESSION['authorized'])) {
 // Ridirezionamento alla pagina di login
 header('Location: form_login.php');
 exit();
 }*/

?> -->

<!DOCTYPE html>
<html>

<head>
    <title>Sondaggio</title>


    <style>
        
    </style>
</head>




<body>

    <form action="sondaggio.php" method="post">

        <label for="nomeSondaggio">Nome Sondaggio</label>
        <input type="text" id="nomeSondaggio" name="nomeSodaggio" placeholder="Inserire il nome del sondaggio" required> <br><br>

        <label for="domanda">Domanda : </label>
        <input type="text" name="domanda" id="domanda" placeholder="Inserire la domanda" required><br><br>

        
        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta1" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta2" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta3" placeholder="Inserire risposta"><br><br>

        <input type="radio" disabled>
        <input type="text" name="risposta" id="risposta4" placeholder="Inserire risposta"><br><br>

        <input type="submit" value="invia">

    </form>

</body>

</html>