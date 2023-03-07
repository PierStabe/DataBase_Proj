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

  <!-- Importo la libreria CSS di Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

  <title>Your Survey</title>

</head>

<body class="container my-3">

  <header>

    <nav class="navbar" style="background-color: #ffdead;">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">
          <img src="../img/questions.png" alt="Logo di Your Survey" width="50" height="50" class="d-inline-block align-text-top">
          Your Survey
        </a>
      </div>
    </nav>

    <h1>Benvenuto in Your Survey</h1>
    <hr>
    <p>Questa è la tua home page, seleziona il sondaggio a cui vuoi rispondere scegliendolo tra la lista degli inviti</p>

  </header>

  <main>
    <p>
      <?php
      // Corpo dello script
      echo ("<p>Benvenuto, " . $_SESSION['email'] . "!</p>");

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

      <button type="button" class="btn btn-success">Crea Sondaggio</button>
      <button type="button" class="btn btn-success">Mostra Inviti</button>

      <a class="btnCreateSurvey" href="form_sondaggio.php">Crea Sondaggio</a><br>

      <!-- Questo bottone deve mandare a una pagina con una lista di sondaggi per cui l'utente ha ricevuto l'invito
      <a class="btnShowSurvey" href="form_sondaggio.php">Crea Sondaggio</a><br> -->

    </form>

  </main>

</body>

</html>