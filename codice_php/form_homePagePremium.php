<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) { 
  //Se l'utente non è settato o se ha fatto il logout avviene il reindirizzato alla pagina di login
  header('Location: form_login.php');
  exit();
}
?>

<!-- HOMEPAGE DELL'UTENTE PREMIUM 
     - Dati utente normale
     - Dati utente dotato di abbonamento
     - Può creare sondaggi
-->

<!DOCTYPE html>
<html>

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Importo la libreria CSS di Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

  <title>Your Survey</title>

  <style>
    .btn {
      display: inline-block;
      padding: 10px 8px;
      background-color: #9900CC;
      color: #FFF;
      border: 1px solid #222;
      border-radius: 10px;
      text-decoration: none;
      font-family: 'Noto Sans', sans-serif;
      font-size: 13px;
      cursor: pointer;
    }
  </style>

</head>

<body class="container my-3">

  <header>

    <nav class="navbar" data-bs-theme="dark" style="background-color: #9900CC;">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">
          <img src="../img/questions.png" alt="Logo di Your Survey" width="50" height="50" class="d-inline-block align-text-top">
          Your Survey
        </a>
      </div>
    </nav>

    <h1 class="text-center">Benvenuto in Your Survey</h1>
    <hr>
    <p class="container text-center" style="max-width: 800px">Questa è la tua home page, crea nuovi sondaggi e seleziona il sondaggio a cui vuoi rispondere scegliendolo tra la lista degli inviti cliccando sul bottone "Mostra Sondaggi"</p>

  </header>

  <main>
    <p>
      <?php
      echo ("<p>Benvenuto, " . $_SESSION['emailPremium'] . "!</p>");
      //unset($_SESSION['logged']);
      ?>
    </p>

    <form>

      <!-- Riassunto dati Utente -->
      <div>
        <b>
          <h4>I tuoi dati</h4>
        </b>
        <p>
          <?php
          echo ("<b><label>Nome: " . $_SESSION['nome'] . "</label></b><br>");
          echo ("<b><label>Cognome: " . $_SESSION['cognome'] . "</label></b><br>");
          echo ("<b><label>Email: " . $_SESSION['emailPremium'] . "</label></b><br>");
          echo ("<b><label>Punti Bonus: " . $_SESSION['totaleBonus'] . "</label></b><br><br>");
          echo ("<b><label>Inizio Abbonamento: " . $_SESSION['dataInizioAbbonamento'] . "</label></b><br>");
          echo ("<b><label>Fine Abbonamento: " . $_SESSION['dataFineAbbonamento'] . "</label></b><br><br>");
          echo ("<b><label>Sondaggi Creati: " . $_SESSION['numSondaggi'] . "</label></b><br><hr>");
          ?>
        </p>
      </div>


      <!-- Bottoni -->
      <div class="container text-center">
        <a class="btn" href="form_sondaggio.php">Crea Sondaggio</a>
        <a class="btn" href="form_sondaggio.php">Mostra Sondaggi</a><br>
        <a class="btn my-2" href="logout.php">Logout</a><br>
      </div>



      <!-- Container per contenere le diverse card con i sondaggi per cui l'utente ha ricevuto l'invito -->

      <div class="container text-center my-5 mx-5">
        <!-- Prima riga della griglia -->
        <div class="row">
          <div class="col">
            <div class="card" style="width: 20rem;">
              <div class="card-body">
                <h5 class="card-title">Titolo Sondaggio 1</h5>
                <h6 class="card-subtitle mb-2 text-muted">Parola Dominio Sondaggio</h6>
                <p class="card-text">Descrizione del dominio</p>
                <!-- Inserire il link al sondaggio -->
                <a href="#" class="card-link">Vai al sondaggio</a>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card" style="width: 18rem;">
              <div class="card-body">
                <h5 class="card-title">Titolo Sondaggio 2</h5>
                <h6 class="card-subtitle mb-2 text-muted">Parola Dominio Sondaggio</h6>
                <p class="card-text">Descrizione del dominio</p>
                <!-- Inserire il link al sondaggio -->
                <a href="#" class="card-link">Vai al sondaggio</a>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card" style="width: 18rem;">
              <div class="card-body">
                <h5 class="card-title">Titolo Sondaggio 3</h5>
                <h6 class="card-subtitle mb-2 text-muted">Parola Dominio Sondaggio</h6>
                <p class="card-text">Descrizione del dominio</p>
                <!-- Inserire il link al sondaggio -->
                <a href="#" class="card-link">Vai al sondaggio</a>
              </div>
            </div>
          </div>
        </div>
      </div>


    </form>

  </main>

</body>

</html>