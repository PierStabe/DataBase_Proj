<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Registrazione</title>
    <style>
        body {
            background-color: oldlace;
            display: flex;
            justify-content: left;
        }

        form {
            display: flex;
            flex-direction: column;
            width: 350px;
        }

        label {
            display: flex;
            flex-direction: column;
            width: 200px;
        }

        input {
            width: 200px;
            margin-bottom: 15px;
        }
    </style>
</head>


<body>
    <form action="register.php" method="POST"> <br>
        <h2>REGISTRAZIONE UTENTE</h2>

        <?php if (isset($_GET['error'])) { ?>
            <p style="color:red">
                <?php echo $_GET['error']; ?>
            </p>
        <?php } ?>            

            <!--
            <?php if(isset($_GET['name'])) { ?>
                <p class="error"></p>
                <input type="text" 
                        name="nome" 
                        id="nome" 
                        placeholder="inserisci nome" 
                        value="<?php echo $_GET['name']; ?>"> <br>
            <?php }else{ ?>
                <input type="text" 
                       name="nome" 
                       placeholder="inserisci nome"> <br>
                <?php } ?>
            
            -->

            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" placeholder="Inserire nome" required>

            <label for="cognome">Cognome</label>
            <input type="text" name="cognome" id="cognome" placeholder="Inserire cognome" required>

            <label for="annoNascita">Anno di Nascita</label>
            <input type="number" name="annoNascita" id="annoNascita" min="1900" max="2023" placeholder="Inserire anno di nascita" required>

            <label for="luogoNascita">Luogo di Nascita</label>
            <input type="text" name="luogoNascita" id="luogoNascita" placeholder="Inserire luogo di nascita" required>

            <label for="email">Email</label>
            <input type="text" name="email" id="email" placeholder="Inserire email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Inserire password" required>

            <label for="confermaPassword">Conferma password</label>
            <input type="password" name="confermaPassword" id="confermaPassword"
                placeholder="Inserire conferma password" required>  <br>

            <input type="submit" value="Registrati">
        
            <p>Hai già un account? <a href="form_login.php">Accedi</a></p>
    </form>
</body>


</html>