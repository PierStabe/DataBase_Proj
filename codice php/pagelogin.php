<?php
if (isset($_POST["username"]) and isset($_POST["password"])) {

   $username = $_POST["username"];
   $password = $_POST["password"];

   // Connessione al DB
   try {
      $pdo = new PDO('mysql:host=localhost;dbname=prog', 'root', 'root');
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   } catch (PDOException $e) {
      echo ("[ERRORE] Connessione al DB non riuscita. Errore: " . $e->getMessage());
      exit();
   }


   try {
      $sql = 'SELECT COUNT(*) AS counter FROM Utente_Accesso  WHERE (Username=:lab1) AND (Password=:lab2)';
      $res = $pdo->prepare($sql);
      $res->bindValue(":lab1", $username);
      $res->bindValue(":lab2", $password);
      $res->execute();
   } catch (PDOException $e) {
      echo ("[ERRORE] Query SQL (Insert) non riuscita. Errore: " . $e->getMessage());
      exit();
   }

   $row = $res->fetch();
   if ($row['counter'] > 0) {
      session_start();
      $_SESSION['authorized'] = 1;
      $_SESSION['name'] = $username;
      header("Location: pagewelcome.php");
   } else {
      header("Location: login.php");
   }
}


?>