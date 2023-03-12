<?php

session_start(); // Iniziamo la sessione

unset($_SESSION['logged']);

session_destroy(); // Eliminiamo la sessione corrente

header("Location: form_login_user.php");

exit();

?>