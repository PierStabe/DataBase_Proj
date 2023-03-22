<?php

session_start(); // Iniziamo la sessione

unset($_SESSION['loggedA']);
unset($_SESSION['loggedU']);

session_destroy(); // Eliminiamo la sessione corrente

header("Location: form_login_user.php");

exit();

?>