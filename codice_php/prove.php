<?php
// Connessione al database MySQL
require_once('pdo.php'); // Connessione al DB

try {
    $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');

    // Operazioni di CRUD su MySQL e MongoDB
    $sql = "INSERT INTO Dominio (parolaChiave, descrizione) VALUES ('PROVAAA3', 'descrizionee3')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
    // Inserimento dei log su MongoDB
    $log = [
        'timestamp' => new MongoDB\BSON\UTCDateTime(),
        'database' => 'ProgettoBasi',
        'tabella' => 'Azienda',
        'operatione' => 'insert',
        'data' => [
            'Codice fiscale' => $codFiscale,
            'Nome' => $nome,
            'Sede' => $sede
        ]
    ];

    $log1 = [
        'timestamp' => new MongoDB\BSON\UTCDateTime(),
        'database' => 'MySQL',
        'table' => 'Dominio',
        'operation' => 'insert',
        'data' => [
            'parola' => '1111',
            'desc' => '2222'
        ]
    ];
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert($log);
    $bulk->insert($log1);
    $manager->executeBulkWrite('progettoBasi.Log', $bulk);

} catch (PDOException $e) {
    echo "Errore: " . $e->getMessage();
}
?>