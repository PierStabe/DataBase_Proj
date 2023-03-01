<?php
session_start();
if (!isset($_SESSION['authorized'])) {
  // Ridirezionamento alla pagina di login
  header('Location: form_login.php');
  exit();
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>

<head>
</head>

<body>
  <b> Pagina di Benvenuto </b><br>
  <p>
    <?php
    // Corpo dello script
    echo ("<h2>Benvenuto, " . $_SESSION['email'] . "!</h2>");

    unset($_SESSION['authorized']);

    ?>
  </p>
</body>

</html>