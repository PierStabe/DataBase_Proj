<!DOCTYPE html>

<html>

<meta charset="UTF=8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crea Domande</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.1/css/bootstrap.min.css">

<head>



</head>

<body class="bg-dark">

    <div class="container">
        <div class="row my-4">
            <div class="col-lh-10 mx-auto">
                <div class="card shadow">
                    <div class="card-header">
                        <h4>Add Items</h4>
                    </div>
                    <div class="card-body p-4">
                        <div id="show_alert"></div>
                        <form action="sondaggio.php" method="POST" id="add_form">
                            <div id="show_item">
                                <div class="row">

                                    <div class="col-md-4 mb-3">
                                        <input type="text" name="testoDomanda[]" class="form-control"
                                            placeholder="Inserire domanda" required>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <input type="number" name="punteggioDomanda[]" class="form-control"
                                            placeholder="Inserire punteggio" value=0 min=0 max=10 required>
                                    </div>

                                    <div class="col-md-3 mb-3 d-grid">
                                        <button class="btn btn-success add_item_btn" onclick="aggiungiDomanda()">Add
                                            more</button>

                                    </div>

                                </div>


                                <div>
                                    <form>
                                        <input type="radio" name="tipo_risposta[]" value="chiusa" class="radioC"
                                            onclick="mostraOpzione(this)" checked>Risposta chiusa

                                        <input type="radio" name="tipo_risposta[]" value="aperta" class="radioA"
                                            onclick="mostraOpzione(this)">Risposta aperta<br><br>

                                    </form>
                                </div>


                                <div id="idChiusa">

                                    <input type="radio" name="risposta" disabled>
                                    <input type="text" name="risposta1[]" id="risposta1" placeholder="Inserire risposta"
                                        required><br><br>


                                    <input type="radio" name="risposta" disabled>
                                    <input type="text" name="risposta2[]" id="risposta2" placeholder="Inserire risposta"
                                        required><br><br>


                                    <input type="radio" name="risposta" disabled>
                                    <input type="text" name="risposta3[]" id="risposta3" placeholder="Inserire risposta"
                                        required><br><br>


                                    <input type="radio" name="risposta" disabled>
                                    <input type="text" name="risposta4[]" id="risposta4" placeholder="Inserire risposta"
                                        required><br><br>
                                </div>

                                <div id="idAperta" style="display:none">
                                    <textarea id="rispostaAperta" name="rispostaAperta" placeholder="Inserire risposta"
                                        rows="4" cols="50"></textarea>
                                </div>

                            </div>

                            <div>
                                <input type="submit" value="Add" class="btn btn-primary w-25" id="add_btn">
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script>


        function aggiungiDomanda() {
            var item = document.createElement("div");
            item.classList.add("row");
            item.innerHTML = `
            <div class="col-md-4 mb-3">
                <input type="text" name="testoDomanda[]" class="form-control" placeholder="Inserire domanda" required>
            </div>
            <div class="col-md-3 mb-3">
                <input type="number" name="punteggioDomanda[]" class="form-control" placeholder="Inserire punteggio" value=0 min=0 max=10 required>
            </div>
            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn">Remove</button>
            </div>
            <div>
            <form>
                <input type="radio" name="tipo_risposta" value="chiusa"
                    onclick="mostraOpzione(this)" checked>Risposta chiusa

                <input type="radio" name="tipo_risposta" value="aperta"
                    onclick="mostraOpzione(this)">Risposta aperta<br><br>

                                </form>
                            </div>


                            <div id="idChiusa">

                                <input type="radio" name="risposta" disabled>
                                <input type="text" name="risposta1[]" id="risposta1" placeholder="Inserire risposta"
                                    required><br><br>


                                <input type="radio" name="risposta" disabled>
                                <input type="text" name="risposta2[]" id="risposta2" placeholder="Inserire risposta"
                                    required><br><br>


                                <input type="radio" name="risposta" disabled>
                                <input type="text" name="risposta3[]" id="risposta3" placeholder="Inserire risposta"
                                    required><br><br>


                                <input type="radio" name="risposta" disabled>
                                <input type="text" name="risposta4[]" id="risposta4" placeholder="Inserire risposta"
                                    required><br><br>
                            </div>

                            <div id="idAperta" style="display:none">
                                <textarea id="rispostaAperta" name="rispostaAperta" placeholder="Inserire risposta"
                                    rows="4" cols="50"></textarea>
                            </div>
                            `;
            var container = document.getElementById("show_item");
            container.appendChild(item);
            var removeBtns = container.getElementsByClassName("remove_item_btn");
            for (var i = 0; i < removeBtns.length; i++) {
                removeBtns[i].addEventListener("click", function () {
                    this.parentNode.parentNode.remove();
                });
            }


        }



        function mostraOpzione(radio) {
            
            var opzione = radio.value;
            var value1 = document.getElementById("idChiusa");
            var value2 = document.getElementById("idAperta");
            //var selectedValue = document.querySelector('input[name="tipo_risposta[]"]:checked').value;


            //document.write(opzione);
            
            if (opzione === "chiusa") {
                value1.style.display = "block";
                value2.style.display = "none";
            } else {
                value1.style.display = "none";
                value2.style.display = "block";
            }
        
        }


        // function mostraOpzione() {
        //     var tipo_risposta = document.getElementsByName('tipo_risposta');
        //     var idChiusa = document.getElementById('idChiusa');
        //     var idAperta = document.getElementById('idAperta');

        //     for (var i = 0; i < tipo_risposta.length; i++) {

        //         if (tipo_risposta[i].checked && tipo_risposta[i].value == 'chiusa') {
        //             idChiusa.style.display = 'block';
        //             idAperta.style.display = 'none';
        //             // var radioButtons = document.getElementsByName('risposta');
        //             // for (var j = 0; j < radioButtons.length; j++) {
        //             //     radioButtons[j].disabled = false;
        //             // }
        //         } else if (tipo_risposta[i].checked && tipo_risposta[i].value == 'aperta') {
        //             idChiusa.style.display = 'none';
        //             idAperta.style.display = 'block';
        //             // var radioButtons = document.getElementsByName('risposta');
        //             // for (var j = 0; j < radioButtons.length; j++) {
        //             //     radioButtons[j].disabled = true;
        //             // }
        //         }
        //     }
        // }


        // function mostraOpzione(radio) {
            
        //     var value1 = document.getElementById("idChiusa");
        //     var value2 = document.getElementById("idAperta");
            
            
        //     for(var i=0;i.tipo_risposta[].length ; i++){

        //     }

        //     var selectedValue = document.querySelector('input[name="tipo_risposta"]:checked').value;


        //     if (selectedValue === "chiusa") {
        //         value1.style.display = "block";
        //         value2.style.display = "none";
        //     } else {
        //         value1.style.display = "none";
        //         value2.style.display = "block";
        //     }
            
        //     var opzione = radio.value;
        //     var aperta = document.getElementById("idAperta");
        //     var chiusa = document.getElementById("idChiusa");

        //     if (opzione == "chiusa") {
        //         chiusa.style.display = "block";
        //         aperta.style.display = "none";

        //         // var radios = document.getElementsByName("risposta");
        //         // for (var i = 0; i < radios.length; i++) {
        //         //     radios[i].disabled = false;
        //         // }

        //         // var risposte = document.getElementsByName("risposta[]");
        //         // for (var i = 0; i < risposte.length; i++) {
        //         //     risposte[i].required = true;
        //         // }
        //     } else {
        //         chiusa.style.display = "none";
        //         aperta.style.display = "block";

        //         // var radios = document.getElementsByName("risposta");
        //         // for (var i = 0; i < radios.length; i++) {
        //         //     radios[i].disabled = true;
        //         //     radios[i].checked = false;
        //         // }

        //         // var risposte = document.getElementsByName("risposta[]");
        //         // for (var i = 0; i < risposte.length; i++) {
        //         //     risposte[i].required = false;
        //         //     risposte[i].value = "";
        //         // }
        //     }
        // }






    </script>

</body>


</html>