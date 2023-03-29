<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up · EFORM</title>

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

        .contenitoreSignUp {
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
        <h1>EFORM</h1>
        <img src="../img/questions.png" alt="Logo di EFORM" width="100" height="100">
    </header>

    <main>
        <form class="contenitoreSignUp" action="registration_user.php" method="POST"> <br>

            <?php if (isset($_GET['error'])) { ?>
                <p style="color:red">
                    <?php echo $_GET['error']; ?>
                </p>
            <?php } ?>

            <fieldset>
                <legend>Registrazione Utente</legend>

                <b><label for="nome">Nome</label></b>
                <input type="text" name="nome" id="nome" placeholder="Inserisci il tuo nome" maxlength=20 required> <br><br>

                <b><label for="cognome">Cognome</label></b>
                <input type="text" name="cognome" id="cognome" placeholder="Inserisci il tuo cognome" maxlength=20 required> <br><br>

                <b><label for="annoNascita">Anno di Nascita</label></b>
                <input type="number" name="annoNascita" id="annoNascita" min="1900" max="2023" placeholder="Inserisci il tuo anno di nascita" required> <br><br>

                <b><label for="luogoNascita">Luogo di Nascita</label></b>
                <input type="text" name="luogoNascita" id="luogoNascita" placeholder="Inserisci il tuo luogo di nascita" maxlength=20 required><br><br>

                <b><label for="email">Email</label></b>
                <input type="text" name="email" id="email" placeholder="Inserisci la tua email" maxlength=40 required><br><br>

                <b><label for="password">Password</label></b>
                <input type="password" name="password" id="password" placeholder="Inserisci una password" required><br><br>

                <b><label for="confermaPassword">Conferma password</label></b>
                <input type="password" name="confermaPassword" id="confermaPassword" placeholder="Conferma la password" required> <br><br><br>

                <input type="submit" value="Sign up">

                <p>Hai già un account? <a href="form_login_user.php">Accedi</a></p>

            </fieldset>

        </form>

    </main>

</body>

</html>