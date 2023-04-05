<?php
// Connessione al database MySQL
require_once('pdo.php'); // Connessione al DB

try {

    // Operazioni di CRUD su MySQL e MongoDB
    // $sql = "INSERT INTO Dominio (parolaChiave, descrizione) VALUES ('PROVAAA3', 'descrizionee3')";
    // $stmt = $pdo->prepare($sql);
    // $stmt->execute();

    $timestamp = date('Y-m-d H:i:s');

    $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
    //Inserimento dei log su MongoDB
    $log = [
        'timestamp' => $timestamp,
        'database' => 'ProgettoBasi',
        'tabella' => 'Utente',
        'operatione' => 'insert',
        'Codice fiscale' => 'cod2',
        'Nome' => 'nom1',
        'Sede' => 'sed1'
    ];

    $logSondaggio = [
        'timestamp' => date("d-m-Y"),
        'database' => 'ProgettoBasi',
        'tabella' => 'Sondaggio',
        'operazione' => 'insert',
        'data' => [
           'Codice' => 1,
           'Titolo' => "titoloSondaggio",
           'Data di apertura' => "05-04-2023",
           'Data di chiusura' => "30-05-2023",
           'Stato' => 'APERTO',
        ]
     ];

    $bulk = new MongoDB\Driver\BulkWrite;

    $bulk->update(
        ['Nome' => 'nom2', 'Sede' => 'sed3'],
        ['$set' => ['operatione' => 'update']],
        ['multi' => true, 'upsert' => false]
    );

    $bulk->update(
        ['data' => 'Codice'],
        ['$set' => ['tabella' => 'ciao']],
        ['multi' => true, 'upsert' => false]
    );

    //$bulk->insert($logSondaggio);
    $bulk->insert($log);
    $manager->executeBulkWrite('progettoBasi.Log', $bulk);

} catch (PDOException $e) {
    echo "Errore: " . $e->getMessage();
}
?>