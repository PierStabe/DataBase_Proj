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
    } else if (empty($password)) { 
        header("Location:form_register.php?error=Password richiesta");
    }  else if ($password != $confPassword) { 
        header("Location:form_register.php?error=Le password non sono uguali");
    } 
    else {

        require_once('pdo.php'); // Connessione al DB

        try {

            // Aggiungiamo una nuova istanza alla tabella UTENTE e LOGIN
            $sql1 = "INSERT INTO UTENTE(Email,Nome,Cognome,AnnoNascita,LuogoNascita,TotaleBonus) VALUES('$email','$nome','$cognome','$annoNascita','$luogoNascita',0)";
            $sql2 = "INSERT INTO LOGIN(Email,Password) VALUES('$email','$password')";
            
            // TODO SONO PROVE, DA ELIMINARE!!
            //$sql3 = "INSERT INTO AMMINISTRATORE(emailAmministratore) VALUES('$email');
            //$sql3 = "INSERT INTO PREMIUM(emailPremium,dataInizioAbbonamento,dataFineAbbonamento,costo,numSondaggi) VALUES('$email','2000-01-01','2050-01-01','1500','0')";
            //$pdo->exec($sql3); 

            $pdo->exec($sql1);
            $pdo->exec($sql2);

            session_start();
            $_SESSION['authorized'] = 1;
            $_SESSION['name'] = $email;
            header("Location: form_login.php"); // Dopo la registrazione, l'utente viene re-indirizzato con header alla pagina di login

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
