<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sondaggio</title>


    <style>
        h1 {
            text-align: center;
        }
    </style>

</head>



<body>

    <h1>Crea Sondaggio</h1>


    <div>
        <form action="creaSondaggio.php" method="POST">

            <label for="titoloSondaggio">Titolo sondaggio:</label>
            <input type="text" name="titoloSondaggio" id="titoloSondaggio"> <br><br>

            <label for="dataChiusura">Data di chiusura:</label>
            <input type="date" name="dataChiusura" id="dataChiusura"><br><br>

            <label for="stato">Stato</label>
            <input type="text" name="stato" id="stato"><br><br>

            <label for="maxUtenti">Massimo numero partecipanti:</label>
            <input type="text" name="maxUtenti" id="maxUtenti"><br><br>

            <label for="parolaChiaveDominio">Selezionare il dominio:</label>
            <input type="text" name="parolaChiaveDominio" id="parolaChiaveDominio"><br><br>


            <input type="submit">

        </form>
    </div>

</body>


</html>