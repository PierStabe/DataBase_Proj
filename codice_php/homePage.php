<?php
session_start();
if (!isset($_SESSION['authorized'])) {
  // Reindirizzamento alla pagina di login
  header('Location: form_login.php');
  exit();
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<!-- COSA SIGNIFICA IL LINK RIGA SOPRA? -->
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
      font-size: 14px;
    }

    img {
      float: right;
      padding: 10px;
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
    
  </main>

</body>

</html>