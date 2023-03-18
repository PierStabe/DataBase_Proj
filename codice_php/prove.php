<!-- <?php
//Ssession_start();
//echo $_SESSION['id'];

$domandone = 'che tempo fa?';
$punteggione = 3;
// $published_year = 2010;


$sql = "CALL InserisciDomanda(:domandone)";

$publishers = [];

$statement = $pdo->prepare($sql);
$statement->bindParam(':domandone', $domandone, PDO::PARAM_INT);
//s$statement->bindParam(':punteggione', $punteggione, PDO::PARAM_INT);
$statement->execute();

$publishers = $statement->fetchAll(PDO::FETCH_ASSOC);

//print_r($publishers);
// // $res->execute();


// $row = $res->fetch();
// $id->$row['id'];




echo 'id = ';


?> -->





