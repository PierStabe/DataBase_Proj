<!--<?php /*
  session_start();
  if (!isset($_SESSION['authorized'])) {
  // Ridirezionamento alla pagina di login
  header('Location: form_login.php');
  exit();
  }
  prova*/
  
    ?> -->

<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
</head>




<body>
    <div style="background-color:lightgrey">
        <p>
            <?php
            // Corpo dello script
            //echo ("<hr>Utente : " . $_SESSION['email'] . "</hr>");
            
            //unset($_SESSION['authorized']);

            ?>
        </p>
    </div>

    <div class="alert" id="div">
        <strong>Hi there!</strong> You've read an important message.
    </div>

    <div style="background-color:white">
        <a href="form_sondaggio.php">Aggiungere sondaggio</a>

    </div>
</body>

</html>