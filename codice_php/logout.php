<?php

session_start(); // Iniziamo la sessione

$_SESSION = array(); // Svuotiamo i dati salvati mettendo dentro la variabile $_SESSION un array vuoto

//unset($_SESSION['logged']);

session_destroy(); // Eliminiamo la sessione corrente

header("Location: form_login.php");

exit();

?>