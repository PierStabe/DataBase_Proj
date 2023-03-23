<?php

session_start();
require_once('pdo.php');

// echo 'tipo : ' .$_SESSION['loggedA'];
// echo 'domanda : ';


// $dominio = $_POST['parolaChiaveDominio'];

$dominio = 'Calcio';

try {
    $emailInteressati = $pdo->prepare("SELECT emailUtente FROM INTERESSE WHERE parolaChiaveDominio = '" . $dominio . "'");
    $emailInteressati->execute();
} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}

$arrayEmail = [];
$i = 0;
while ($email = $emailInteressati->fetch()) {
    $arrayEmail[$i] = $email['emailUtente'];
    $i++;
}

for ($i = 0; $i < count($arrayEmail); $i++) {

    //echo 'email : ' .$arrayEmail[$i];

}

// $_POST['maxUtenti']

$numInvitati = 3;


if ($numInvitati < count($arrayEmail)) {
    // It returns array of random keys
    $emailsRandom = array_rand($arrayEmail, $numInvitati);



    // for ($i = 0; $i < count($_POST['testoDomanda']); $i++) {


    try {
        for ($i = 0; $i < count($emailsRandom); $i++) {

            // $inviti = $pdo->prepare("CALL InserisciInvito('" . $arrayEmail[$emailsRandom[$i]] . "', 1);");
            // $inviti->execute();
            echo 'email : ' . $arrayEmail[$emailsRandom[$i]];

        }
    } catch (PDOException $e) {
        echo ("[ERRORE] Dati azienda non estrapolati. Errore: " . $e->getMessage());
        exit();
    }

} else {
    //echo 'else';

    for ($i = 0; $i < count($arrayEmail); $i++) {

        $inviti = $pdo->prepare("CALL InserisciInvito('" .$arrayEmail[$i]. "', 1);");
        $inviti->execute();
        //echo 'email : ' . $arrayEmail[$emailsRandom[$i]];

    }
}

?>