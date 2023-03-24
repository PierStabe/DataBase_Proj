<?php

try {
    $count = $pdo->prepare("SELECT COUNT(*) AS contatore FROM DOMINIO WHERE parolaChiave = '" . $_POST['dominio'] . "'");
    $count -> execute();

    $row = $count->fetch();
 } catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
 }
 if($row['contatore'] == 0){
    $domanda = $pdo->prepare("CALL inserisciDominio('" . $_POST["dominio"] . "', '" . $_POST["descrizione"] . "');");
    $domanda->execute();
 }



 echo 'ok';
?>


