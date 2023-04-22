<?php
session_start();
if (!isset($_SESSION['loggedA']) || $_SESSION['loggedA'] !== true) {
  //Se l'azienda non è settata o se ha fatto il logout avviene il reindirizzato alla pagina di login
  header('Location: form_login_azienda.php');
  exit();
}

// Connetto il DB
require_once('pdo.php');

// Estraggo i dati dei sondaggi per mostrarli all'utente nelle cards (vedi body)
try {
  $codFiscale = $_SESSION['codFiscale'];

  // Estraggo i dati dell'utente
  $sql_dataAzienda = "SELECT * FROM AZIENDA WHERE codFiscale = '$codFiscale'";
  $res_dataAzienda = $pdo->prepare($sql_dataAzienda);
  $res_dataAzienda->execute();

  $sql_sondaggi = "SELECT titolo, codice, parolaChiave, descrizione FROM SONDAGGIO, DOMINIO WHERE parolaChiave = parolaChiaveDominio";
  $res_sondaggi = $pdo->prepare($sql_sondaggi);
  $res_sondaggi->execute();
} catch (PDOException $e) {
  echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
  exit();
}

?>

<!-- HOMEPAGE DELL'AZIENDA
     - Dati azienda
     - Può creare sondaggi
-->

<!DOCTYPE html>
<html>

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Importo la libreria CSS di Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

  <title>EFORM</title>

  <style>
    .btn {
      display: inline-block;
      padding: 10px 8px;
      background-color: #9900CC;
      color: #FFF;
      width: 200px;
      border: 1px solid #222;
      border-radius: 10px;
      text-decoration: none;
      font-family: 'Noto Sans', sans-serif;
      font-size: 13px;
      cursor: pointer;
    }

    .footer-text {
      color: #FFF;
      font-size: 12px;
      font-style: italic;
    }
  </style>

</head>

<body class="container my-3">

  <header>

    <nav class="navbar" data-bs-theme="dark" style="background-color: #9900CC;">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">
          <img src="../img/questions.png" alt="Logo di EFORM" width="50" height="50" class="d-inline-block align-text-top">
          EFORM
        </a>
      </div>
    </nav>
    <br>

    <!-- Bottoni -->
    <div class="container text-center">
      <a class="btn my-2 mx-2" href="form_creaSondaggio.php">Crea Sondaggio</a>
      <a class="btn my-2 mx-2" href="logout.php">Logout</a><br>
    </div>
    <br><hr>

    <h1 class="text-center">Benvenuto in EFORM</h1>
    <hr>
    <p class="container text-center" style="max-width: 800px">Questa è la tua home page, crea nuovi sondaggi per gli utenti di EFORM</p>

  </header>

  <main>

    <div>
      <div class="container">
        <div class="row align-items-start">
          <!-- Riassunto dati Azienda -->
          <div class="col">
            <b>
              <h4 class="text-center">I tuoi dati</h4>
            </b><br>
            <p>
              <?php
              $dataAzienda = $res_dataAzienda->fetch();
              echo '
              <p>
                <b>Codice Fiscale: ' . $dataAzienda['codFiscale'] . '</b><br><br>
                <b>Nome: ' . $dataAzienda['nome'] . '</b><br><br>
                <b>Sede: ' . $dataAzienda['sede'] . '</b><br><br>
                <b>Email: ' . $dataAzienda['email'] . '</b><br><br>
              </p>
              ';
              ?>
            </p>
          </div>
          <!-- Visualizza Statistiche Sondaggi -->
          <div class="col text-center">
            <b>
              <h4 class="text-center">Statistiche Sondaggi</h4>
            </b>
            <p>
              <br><br>
              <img src="../img/bar-graph.png" alt="Immagine di una statistica" width="100" height="100"><br>
              <a class="btn my-4" href="form_homeStatistiche.php">Statistiche</a>
            </p>
          </div>

        </div>
      </div>
    </div>
    <br><br>

  </main>

  <footer class="footer-text">
    <div class="container my-3" style="max-width: 1800px; background-color: #9900CC; padding: 15px;">
      <div class="container text-center">
        <div class="row align-items-start">
          <div class="col">
            <h5>Credits</h5>
            <small>
              <p>Roberto Mitugno 0000970439<br>Piero Stabellini 0000975120</p>
            </small>

            <h5>Contattaci</h5>
            <small>
              <p>roberto.mitugno@studio.unibo.it<br>piero.stabellini@studio.unibo.it</p>
            </small>
          </div>
          <div class="col">
            <br>
            <h5>Informazioni sul corso</h5>
            <small>
              <p>Corso - Basi di Dati<br>Informatica Per Il Management - Unibo<br>Docente - Marco Di Felice<br>Anno Accademico - 2022/23</p>
            </small>
          </div>
        </div>
      </div>
    </div>
  </footer>

</body>

</html>