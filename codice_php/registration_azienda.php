<?php

$nome = $_POST['nome'];
$sede = $_POST['sede'];
$email = $_POST['email'];
$codFiscale = $_POST['codFiscale'];
$password = $_POST['password'];
$confPassword = $_POST['confermaPassword'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

if (isset($_POST['email']) && isset($_POST['password'])) {

    if (empty($codFiscale)) {
        header("Location:form_registration_azienda.php?error=Codice Fiscale richiesto");
    } else if (empty($password)) {
        header("Location:form_registration_azienda.php?error=Password richiesta");
    } else if (!(($codFiscale > 99999999) && ($codFiscale < 1000000000))) {
        header("Location:form_registration_azienda.php?error=Codice Fiscale errato (composto da 9 cifre)");
    } else if ($password != $confPassword) {
        header("Location:form_registration_azienda.php?error=Le password inserite non coincidono");
    } else {

        require_once('pdo.php'); // Connessione al DB

        try {
            // Verifico che il codice fiscale inserito non sia già utilizzato da un altro
            $sql = "SELECT codFiscale FROM AZIENDA";
            $result = $pdo->prepare($sql);
            $result->execute();

            while ($codfis2control = $result->fetch()) {
                
                if ($codfis2control['codFiscale'] == $codFiscale) {
                    $found = true;
                    break;
                }

            } 

            if ($found == true) {
                header("Location:form_registration_azienda.php?error=Codice Fiscale già registrato su Your Survey, cambialo o vai alla sezione Sign in");
                exit();;
            } 
            // La nuova azienda può essere registrata
            else {
                // Aggiungiamo una nuova istanza alla tabella AZIENDA e LOGIN
                $sql1 = "INSERT INTO AZIENDA(codFiscale,nome,sede,email) VALUES('$codFiscale','$nome','$sede','$email')";
                $sql2 = "INSERT INTO LOGIN_AZIENDA(codFiscale,password) VALUES('$codFiscale','$hashed_password')";
                
                $pdo->exec($sql1);
                $pdo->exec($sql2);

                header("Location: form_login_azienda.php"); // Dopo la registrazione, l'azienda viene re-indirizzato con header alla pagina di login
            }

        } catch (PDOException $e) {
            echo $sql . "<br>" . $e->getMessage();
            exit();
        }
    }
} else {
    header("Location: form_registration_azienda.php");
    exit();
}
$pdo = null;
?>