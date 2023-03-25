<?php
try {
    $pdo = new PDO('mysql:host=localhost; dbname=ProgettoBasi', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
    exit();
}

if (!empty($_POST["keyword"])) {

    $res_domini = $pdo->prepare("SELECT * FROM DOMINIO WHERE parolaChiave=:parola");
    $res_domini->bindValue(":parola", $_POST["keyword"]);
    $res_domini->execute();

    if ($res_domini) {

        while ($row = $res_domini->fetch()) {
            $description = $row["descrizione"];
        }
        echo $description;  
    }
    else {
        echo "";
    }

}
?>