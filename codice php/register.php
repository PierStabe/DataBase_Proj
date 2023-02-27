<?php

$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$dataNascita = $_POST['dataNascita'];
$luogoNascita = $_POST['luogoNascita'];
$username = $_POST['username'];
$password = $_POST['password'];
$confPassword = $_POST['confermaPassword'];
//$hashed_password = password_hash($password, PASSWORD_DEFAULT);

if (isset($_POST['username']) && isset($_POST['password'])) {


    if (empty($username)) {
        header("Location:form_register.php?error=Username richiesto");
    } else if (empty($password)) { //label password empty
        header("Location:form_register.php?error=Password richiesta");
    }  else if ($password != $confPassword) { //label password empty
        header("Location:form_register.php?error=Le password non sono uguali");
    } 
    else {

        // Connessione al DB
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=prog', 'root', 'root');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            $sql1 = "INSERT INTO UTENTE(Nome,Cognome,AnnoNascita,LuogoNascita,TotaleBonus) VALUES('$nome','$cognome','$dataNascita','$luogoNascita',0)";
            $sql2 = "INSERT INTO UTENTE_ACCESSO(Nome,Cognome,Username,Password) VALUES('$nome','$cognome','$username','$password')";


            $pdo->exec($sql1);
            $pdo->exec($sql2);

            session_start();
            $_SESSION['authorized'] = 1;
            $_SESSION['name'] = $username;
            header("Location: pageMain.php"); //header mi manda ad una pagina

         } catch (PDOException $e) {
            echo $sql . "<br>" . $e->getMessage();
            exit();
        }
    }

} else {
    header("Location: form_register.php");
    exit();
}
$pdo = null;


?>