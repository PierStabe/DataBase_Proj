<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    body {
      padding-top: 80px;
      box-sizing: border-box;
      font-family: 'Noto Sans', sans-serif;
      font-size: 18px;

    }

    .contenitore {
      max-width: 800px;
      padding: 0 15px;
      margin: auto;
    }

    .insert{
      position: relative;
      margin-bottom: 1.25em
    }

    input {
      border: 0;
      border-bottom: 3px solid #dfdfdf;
      outline: none;
      font-size: 1em;
      width: 100%;
      height: 55px;
    }




  </style>
</head>

<body>


  <div class="contenitore">

    <form action='login.php' method="post"> <br>
      <h1> LOGIN UTENTE </h1><br>

      <?php if (isset($_GET['error'])) { ?>
        <i><p style="color:red" >
          <?php echo $_GET['error']; ?>
        </p></i>
      <?php } ?>
      <p>

        <div class="insert">
          <label for="email">Email</label><br>
          <input type='email' name="email" id="email" required> <br><br>
        </div>

        <div class="insert">
          <label for="password">Password</label><br>
          <input type='password' name="password" id="password" required> <br><br><br>
        </div>


        <div> <input type='submit' value='Login'></div>
        <p>Non sei ancora registrato ? <a href="form_register.php">Registrati</a></p>

    </form>
  </div>
</body>

</html>