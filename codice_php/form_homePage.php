<?php
session_start();
if (!isset($_SESSION['authorized'])) {
  // Reindirizzamento alla pagina di login
  header('Location: form_login.php');
  exit();
}
?>

<!DOCTYPE html>
<html>

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Survey</title>

  <style>
    body {
      padding-top: 10px;
      box-sizing: border-box;
      font-family: 'Noto Sans', sans-serif;
      font-size: 13px;
    }

    img {
      float: right;
      padding: 10px;
    }

    .btnCreateSurvey {
      display: inline-block;
      padding: 3px 6px;
      background-color: #444;
      color: #FFF;
      border: 1px solid #222;
      border-radius: 3px;
      text-decoration: none;
      font-family: arial, verdana, sans-serif;
      font-size: 12px;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <header>
    <h1>Benvenuto in Your Survey</h1>
    <hr>
    <h3>Questa è la tua home page, seleziona il sondaggio a cui vuoi rispondere scegliendolo tra la lista degli inviti</h3>
    <img src="../img/questions.png" alt="Logo di Your Survey" width="300" height="300">
  </header>

  <main>
    <p>
      <?php
      // Corpo dello script
      echo ("<h2>Benvenuto, " . $_SESSION['email'] . "!</h2>");

      unset($_SESSION['authorized']);

      ?>
    </p>

    <form>
      <label>Dati UTENTE</label><br>
      <label>Nome Azienda</label><br>
      <label>Sede</label><br>
      <label>Codice Fiscale</label><br><br>

      <label>Dati AZIENDA</label><br>
      <label>Data Inizio Abbonamento</label><br>
      <label>Data Fine Abbonamento</label><br>
      <label>Costo Abbonamento</label><br>
      <label>Numero Sondaggi Creati</label><br><br>

      <a class="btnCreateSurvey" href="form_sondaggio.php">Crea Sondaggio</a><br>

      <!-- Questo bottone deve mandare a una pagina con una lista di sondaggi per cui l'utente ha ricevuto l'invito
      <a class="btnShowSurvey" href="form_sondaggio.php">Crea Sondaggio</a><br> -->

    </form>

  </main>

</body>

</html>