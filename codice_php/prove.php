<?php
// Connessione al database MySQL
require_once('pdo.php'); // Connessione al DB

try {

    // Operazioni di CRUD su MySQL e MongoDB
    $sql = "INSERT INTO Dominio (parolaChiave, descrizione) VALUES ('PROVAAA3', 'descrizionee3')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $timestamp = date('Y-m-d H:i:s');

    $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
    // Inserimento dei log su MongoDB
    $log = [
        [

            'timestamp' => $timestamp,
            'database' => 'ProgettoBasi',
            'tabella' => 'Azienda',
            'operatione' => 'insert',
            'data' => [
                'Codice fiscale' => 'cod',
                'Nome' => 'nom',
                'Sede' => 'sed'
            ]

        ],
        [
            'timestamp' => new MongoDB\BSON\UTCDateTime(),
            'database' => 'MySQL',
            'table' => 'Dominio',
            'operation' => 'insert',
            'data' => [
                'parola' => '1111',
                'desc' => '2222'
            ]
        ]
    ];
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert($log);
    //$bulk->insert($log1);
    $manager->executeBulkWrite('progettoBasi.Log', $bulk);

} catch (PDOException $e) {
    echo "Errore: " . $e->getMessage();
}
?>