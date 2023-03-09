<?php
require_once('pdo.php');
$email = 'user2@yahoo.it';
try {
    $sql = "SELECT * FROM Utente, Login WHERE Utente.email = 'user2@yahoo.it' AND Utente.email = Login.email";
    $res = $pdo->prepare($sql);
    $res->execute();

    
} catch (PDOException $e) {
    echo ("[ERRORE] Dati utente non estrapolati. Errore: " . $e->getMessage());
    exit();
}
?>



<html>


<body>


    <table class="table">
        <tr>
            <th>nome</th>
            <th>cognome</th>
            <th>email</th>
            <th>totaleBonus</th>
        </tr>

        <tr>
            <?php
            while ($row = $res->fetch()) {
                $nome = $row['nome'];
                $cognome = $row['cognome'];
                $email = $row['email'];
                $totaleBonus = $row['totaleBonus'];

                echo '  <td> ' . $nome . ' </td>
                        <td> ' . $cognome . ' </td>
                        <td> ' . $email . ' </td>
                        <td> ' . $totaleBonus . ' </td>
                                        
        </tr>';
            } ?>


    </table>


</body>

</html>