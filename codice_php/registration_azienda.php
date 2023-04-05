<?php

$nome = $_POST['nome'];
$sede = $_POST['sede'];
$email = $_POST['email'];
$codFiscale = $_POST['codFiscale'];
$password = $_POST['password'];
$confPassword = $_POST['confermaPassword'];
$hashed_password = md5($password);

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
        $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
        $bulk = new MongoDB\Driver\BulkWrite;
        $timestamp = date('Y-m-d H:i:s');


        try {
            // Verifico con la stored procedure che il codice fiscale inserito non sia già registrato e creo la nuova istanza di AZIENDA e LOGIN_AZIENDA
            $procedure = $pdo->prepare("CALL creaAzienda('$codFiscale','$nome','$sede','$email','$hashed_password',@registrato)");
            $procedure->execute();

            $logAzienda = [
                'timestamp' => $timestamp,
                'database' => 'ProgettoBasi',
                'tabella' => 'Azienda',
                'operazione' => 'insert',
                'data' => [
                    'Codice fiscale' => $codFiscale,
                    'Nome' => $nome,
                    'Sede' => $sede,
                    'Email' => $email
                ]
            ];
            $bulk->insert($logAzienda);


            $logLoginAzienda = [
                'timestamp' => $timestamp,
                'database' => 'ProgettoBasi',
                'tabella' => 'Login_azienda',
                'operazione' => 'insert',
                'data' => [
                    'Codice fiscale' => $codFiscale,
                    'Password' => $hashed_password
                ]
            ];
            $bulk->insert($logLoginAzienda);
            $manager->executeBulkWrite('progettoBasi.Log', $bulk);

            $risultato = $pdo->prepare("SELECT @registrato");
            $risultato->execute();

            $controllo = $risultato->fetch();

            if ($controllo['@registrato'] == 0) { // Il codice fiscale esiste già nel DB, messaggio di errore
                header("Location:form_registration_azienda.php?error=Codice Fiscale già registrato su EFORM, cambialo o vai alla sezione Sign in");
                exit();
            }
            else {
                header("Location: form_login_azienda.php"); // Dopo la registrazione, l'azienda viene re-indirizzato con header alla pagina di login
            }
        } catch (PDOException $e) {
            echo ("[ERRORE] Errore durante la fase di sign up. Errore: " . $e->getMessage());
            exit();
        }
    }
} else {
    header("Location: form_registration_azienda.php");
    exit();
}
$pdo = null;
?>