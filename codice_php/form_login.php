<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    body {
      display: flex;
    }
  </style>
</head>

<body>

  <form action='login.php' method="post"> <br>
    <h2> LOGIN UTENTE </h2>
    <bh>


      <?php if (isset($_GET['error'])) { ?>
        <p style="color:red">
          <?php echo $_GET['error']; ?>
        </p>
      <?php } ?>
      <p>

        <label for="username">Username:</label><br>
        <input type='text' name="username" id="username" required> <br><br>

        <label for="password">Password:</label><br>
        <input type='password' name="password" id="password" required> <br><br>

      </p>

      <div> <input type='submit' value='Login'></div>
      <p>Non sei ancora registrato ? <a href="form_register.php">Registrati</a></p>

  </form>

  <!-- prova prova prova Cambio percorso
      -->

</body>

</html>