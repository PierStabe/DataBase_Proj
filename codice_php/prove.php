<?php

session_start();
require_once('pdo.php');

for($i = 0;$i<count($_POST['btnOpzione']);$i++){
   echo $_POST['btnOpzione'][$i];
}

echo 'ok';
?>