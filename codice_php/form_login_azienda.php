<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in · Your Survey</title>

  <style>
    body {
      padding-top: 10px;
      box-sizing: border-box;
      font-family: 'Noto Sans', sans-serif;
      font-size: 13px;
    }

    .top {
      max-width: 700px;
      padding: 15px 15px;
      margin: auto;
      text-align: center;
      font-family: Verdana, Geneva, Tahoma, sans-serif;
    }

    .contenitoreSignIn {
      max-width: 700px;
      padding: 15px 15px;
      margin: auto;
    }

    input {
      border: 0;
      border-bottom: 3px solid #dfdfdf;
      outline: none;
      font-size: 1em;
      width: 100%;
      height: 40px;
    }
  </style>

</head>

<body>

  <header class="top">
    <h1>YOUR SURVEY</h1>
    <img src="../img/questions.png" alt="Logo di Your Survey" width="100" height="100">
  </header>

  <main>
    <form class="contenitoreSignIn" action='login_azienda.php' method="POST"> <br>

      <fieldset>
        <legend>Login Azienda</legend>

        <?php if (isset($_GET['error'])) { ?>
          <i>
            <p style="color:red">
              <?php echo $_GET['error']; ?>
            </p>
          </i>
        <?php } ?>
        <br>

        <b><label for="codFiscale">Codice Fiscale</label></b>
        <input type='codFiscale' name="codFiscale" id="codFiscale" placeholder="Inserire codice fiscale" required> <br><br>

        <b><label for="password">Password</label></b>
        <input type='password' name="password" id="password" placeholder="Inserire password" required> <br><br><br>

        <input type='submit' value='Sign in'>
        <p>Non sei ancora un'azienda registrata? <a href="form_registration_azienda.php">Registrati subito</a><br></p>
        <p>Sei un utente? <a href="form_login_user.php">Accedi da qui</a></p>

      </fieldset>

    </form>

  </main>

</body>

</html>