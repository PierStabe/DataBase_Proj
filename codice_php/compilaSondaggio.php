<?php
session_start();
require_once('pdo.php');

try {

    if (isset($_POST['inviaRisposta'])) {
        // foreach scorro array passato che ha come chiave l'id della domanda e come valore il radio selezionato
        foreach ($_POST as $tipoDomanda => $opzioneSelezionata) { // chiave => valore dove la chiave può essere DC (Domanda Chiusa) o DA (Domanda Aperta)
            
            if (str_starts_with($tipoDomanda, "DC")) {
                // Fare l'insert nella tabella RISPOSTA_CHIUSA

            } else if (str_starts_with($tipoDomanda, "DA")) {
                // Fare l'insert nella tabella RISPOSTA_APERTA

            } else {
                // Viene passato il nome del bottone "inviaRisposta" e semplicemente lo ignoro
            }
        }
        
    }

} catch (PDOException $e) {
    echo ("[ERRORE] Dati non estrapolati. Errore: " . $e->getMessage());
    exit();
}



// Una volta che l'utente ha risposto al sondaggio viene reindirizzato alla sua homepage
// if (isset($_SESSION['loggedAdmin'])) {
//     header("Location:form_homePageAdmin.php");
// } else if (isset($_SESSION['loggedPremium'])) {
//     header("Location:form_homePagePremium.php");
// } else {
//     header("Location:form_homePageUser.php");
// }

?>