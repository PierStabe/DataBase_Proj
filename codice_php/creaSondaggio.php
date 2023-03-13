<?php

require_once('pdo.php'); // Connessione al DB



try {
    $sql = "INSERT INTO SONDAGGIO(codice, dataCreazione, dataChiusura, stato, maxUtenti, titolo, parolaChiaveDominio) VALUES()";
} catch (PDOException $e) {
    echo ("[ERRORE] Corrispondenza dati inseriti non trovata. Errore: " . $e->getMessage());
    exit();
}



?>