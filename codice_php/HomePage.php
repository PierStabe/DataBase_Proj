<?php/*
session_start();
if (!isset($_SESSION['authorized'])) {
    // Ridirezionamento alla pagina di login
    header('Location: form_login.php');
    exit();
}
*/
?>

<!DOCTYPE html>
<html>

<head>
</head>

<body>
    <div style="background-color:lightgrey">
        <p>
            <?php
            // Corpo dello script
            echo ("<hr>Utente : " . $_SESSION['email'] . "</hr>");

            unset($_SESSION['authorized']);

            ?>
        </p>
    </div>
    <div style="background-color:white">
        <a href="form_login.php">Aggiungere sondaggio</a>

    </div>
</body>

</html>