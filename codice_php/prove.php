<?php

//session_start();
require_once('pdo.php');

// Estraggo i domini già registrati e gli utenti per gli inviti
try {
    $dominio = $pdo->prepare("SELECT * FROM DOMINIO");
    $dominio->execute();


} catch (PDOException $e) {
    echo ("[ERRORE] Query SQL non riuscita. Errore: " . $e->getMessage());
    exit();
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>



    <!-- <script>

        function riempiDescrizione() {

            var select = document.getElementById("parolaChiaveDominio");

            //document.cookie = 'variabile=' + select.value;

            var valoreOpzione = select.value;

            <?php

            //$x = $_COOKIE['variabile'];
            // $result = $pdo->prepare("SELECT descrizione FROM DOMINIO WHERE parolaChiave = '" +  valoreOpzione + "';");
            // $result->execute();

            // $row = $result->fetch();
            // $valore = $row['descrizione'];
            //$valore = 'comdoo';
            
            ?>

            var input = document.getElementById("descrizioneDominio");

            input.value = "<?php echo $valore; ?>";
        }

        
    </script>  -->


    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $("#search-box").keyup(function () {
                $.ajax({
                    type: "POST",
                    url: "readCountry.php",
                    data: 'keyword=' + $(this).val(),
                    beforeSend: function () {
                        $("#search-box").css("background", "#FFF url(LoaderIcon.gif) no-repeat 165px");
                    },
                    success: function (data) {
                        $("#suggesstion-box").show();
                        $("#suggesstion-box").html(data);
                        $("#search-box").css("background", "#FFF");
                    }
                });
            });
        });
        function selectCountry(val) {
            $("#search-box").val(val);
            $("#suggesstion-box").hide();
        }
    </script>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

</head>



<body>
    <b><label for="parolaChiaveDominio">Dominio</label></b><br>
    <input list="dominio" id="parolaChiaveDominio" name="parolaChiaveDominio" style="width: 300px;"
        onchange="riempiDescrizione()" required form="invio">
    <datalist id="dominio">

        <?php
        // Prendo i dati dei sondaggi da $res_sondaggi (estratto con query iniziale)
        while ($dominio = $res_domini->fetch()) {
            echo '
                <option value=' . $dominio['parolaChiave'] . '>
            ';
        }
        ?>

    </datalist><br><br>





    <b><label for="descrizioneDominio">Descrizione breve del sondaggio</label></b><br>
    <textarea name="descrizioneDominio" id="descrizioneDominio" cols="60" rows="3"></textarea><br><br>
</body>

</html>