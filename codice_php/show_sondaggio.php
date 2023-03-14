<?php

try {
    $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
    exit();
}

// TODO non so cosa farmene per adesso ma serve per il bottone Mostra Sondaggi


?>