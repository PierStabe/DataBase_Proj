<html>

<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#dominio").keyup(function () {        //
                $.ajax({
                    type: "POST",
                    url: "ricercaDominio.php",
                    data: 'keyword=' + $(this).val(),
                    beforeSend: function () {
                        $("#dominio").css("background", "#FFF no-repeat 165px");
                    },
                    success: function (data) {
                        $("#descrizione").show();
                        $("#descrizione").attr('value', data);
                        if(data != ''){
                            $("#descrizione").attr('readonly', data);
                        }
                        $("#dominio").css("background", "#FFF");
                    }
                });
            });
        });
    </script>

</head>


<body>
    <h1>jQuery AJAX Autocomplete - Country Example</h1>
    <div class="frmSearch">

        <!-- una volta che sottometto il form, controlla che CALCIO esiste -> no modifica descrizione. -->

        <input type="text" name="dominio" id="dominio" placeholder="dominio"/>  
        <br>
        <label for="descrizione">Descrizione dominio:</label> <br>
        <input type="text" name="descrizione" id="descrizione" style="width:500px"/>


    </div>

    <button class="btn my-4" type="submit">CREA SONDAGGIO</button>

</body>

</html>