<?php

//settiamo le variabili username e password con i valori dati in input dall'utente
$email = $_POST["email"];
$password = $_POST["password"];

// Connessione al DB
try {
    $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
    exit();
}

?>