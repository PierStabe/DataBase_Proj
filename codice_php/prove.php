<?php

$sql_opz1 = $pdo->prepare("SELECT COUNT(*) as 'contatore' FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = $domandaId AND numeroOpzione = 1");
$sql_opz1->execute();
$perceOpz1 = $sql_opz1->fetch();


?>