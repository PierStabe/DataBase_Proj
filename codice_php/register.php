<?php

$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$annoNascita = $_POST['annoNascita'];
$luogoNascita = $_POST['luogoNascita'];
$email = $_POST['email'];
$password = $_POST['password'];
$confPassword = $_POST['confermaPassword'];
//$hashed_password = password_hash($password, PASSWORD_DEFAULT);

if (isset($_POST['email']) && isset($_POST['password'])) {


    if (empty($email)) {
        header("Location:form_register.php?error=Email richiesta");
    } else if (empty($password)) { //label password empty
        header("Location:form_register.php?error=Password richiesta");
    }  else if ($password != $confPassword) { //label password empty
        header("Location:form_register.php?error=Le password non sono uguali");
    } 
    else {

        // Connessione al DB
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=ProgettoBasi', 'root', 'root');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            $sql1 = "INSERT INTO UTENTE(Email,Nome,Cognome,AnnoNascita,LuogoNascita,TotaleBonus) VALUES('$email','$nome','$cognome','$annoNascita','$luogoNascita',0)";
            $sql2 = "INSERT INTO LOGIN(Email,Password) VALUES('$email','$password')";


            $pdo->exec($sql1);
            $pdo->exec($sql2);

            session_start();
            $_SESSION['authorized'] = 1;
            $_SESSION['name'] = $email;
            header("Location: form_homePage.php"); //header mi manda ad una pagina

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