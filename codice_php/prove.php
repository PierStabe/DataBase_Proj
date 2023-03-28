<?php


session_start();

require_once('pdo.php');

try {

    $sql_opz1 = $pdo->prepare("SELECT emailUtente FROM DOMANDA, RISPOSTA_CHIUSA WHERE id = idDomandaChiusa AND id = 1 AND numeroOpzione = 1");
    $sql_opz1->execute();

} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}


// echo count($perceOpz1);

// while ($perceOpz1 = $sql_opz1->fetch()) {

//     echo 'count : ' . count($perceOpz1);

//     echo '<select name="pets" id="pet-select">';
//     for ($i = 0; $i < count($perceOpz1); $i++) {
//             echo '<option value="">--Please choose an option--</option>
//             <option value="'.$i.'">'.$perceOpz1['emailutente'][$i].'</option>';

//     }
//     echo '</select>';
// }

echo '<select name="email" id="email" style="width: 300px;">';
echo '<option value="utente">Utenti</option>';
    // while ($perceOpz1 = $sql_opz1->fetch()) {

    //     echo '<option value="' . $perceOpz1['emailUtente'] . '">' . $perceOpz1['emailUtente'] . '</option>';
    // }
    echo '</select><br><br>';


?>