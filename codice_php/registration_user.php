<?php

$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$annoNascita = $_POST['annoNascita'];
$luogoNascita = $_POST['luogoNascita'];
$email = $_POST['email'];
$password = $_POST['password'];
$confPassword = $_POST['confermaPassword'];
$hashed_password = md5($password);
;

if (isset($_POST['email']) && isset($_POST['password'])) {

    if (empty($email)) {
        header("Location:form_registration_user.php?error=Email richiesta");
    } else if (empty($password)) {
        header("Location:form_registration_user.php?error=Password richiesta");
    } else if ($password != $confPassword) {
        header("Location:form_registration_user.php?error=Le password inserite non coincidono");
    } else {

        require_once('pdo.php'); // Connessione al DB

        try {
            // Verifico con la stored procedure che la mail inserita non sia già registrata e creo la nuova istanza di UTENTE e LOGIN_UTENTE
            $procedure = $pdo->prepare("CALL creaUtente('$email','$hashed_password','$nome','$cognome','$annoNascita','$luogoNascita',0,@registrato)");
            $procedure->execute();

            $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
            $bulk = new MongoDB\Driver\BulkWrite;
            $timestamp = date('Y-m-d H:i:s');


            $logUtente = [
                'timestamp' => $timestamp,
                'database' => 'ProgettoBasi',
                'tabella' => 'Utente',
                'operazione' => 'insert',
                'data' => [
                    'Email' => $email,
                    'Nome' => $nome,
                    'Cognome' => $cognome,
                    'Anno di nascita' => $annoNascita,
                    'Luogo di nascita' => $luogoNascita,
                    'Totale bonus' => 0
                ]
            ];
            $bulk->insert($logUtente);

            $logLoginUtente = [
                'timestamp' => $timestamp,
                'database' => 'ProgettoBasi',
                'tabella' => 'Login_User',
                'operazione' => 'insert',
                'data' => [
                    'Email' => $email,
                    'Password' => $hashed_password,
                    'Tipo di utente' => 'user'
                ]
            ];
            
            $bulk->insert($logLoginUtente);
            $manager->executeBulkWrite('progettoBasi.Log', $bulk);

            $risultato = $pdo->prepare("SELECT @registrato");
            $risultato->execute();

            $controllo = $risultato->fetch();

            if ($controllo['@registrato'] == 0) { //La mail inserita è già registrata nel DB, messaggio di errore
                header("Location:form_registration_user.php?error=Email già registrata su EFORM, cambiala o vai alla sezione Sign in");
                exit();
            } else {
                header("Location: form_login_user.php"); // Dopo la registrazione, l'utente viene re-indirizzato con header alla pagina di login
            }
        } catch (PDOException $e) {
            echo ("[ERRORE] Errore durante la fase di sign up. Errore: " . $e->getMessage());
            exit();
        }
    }
} else {
    header("Location: form_registration_user.php");
    exit();
}
$pdo = null;

?>