<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Domande e risposte</title>

    <script type="text/javascript" src="script.js"></script>
</head>

<body>


    <form action="sondaggio.php" method="post" id="invio">

        <div class="domanda">
            <label for="testoDomanda">Domanda:</label>
            <input type="text" name="testoDomanda[]" required form="invio">

            <label for="punteggioDomanda">Punteggio:</label>
            <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                placeholder="Inserire punteggio" min=0 max=10 form="invio"> <br><br>


            <label for="tipo-risposta">Tipo di risposta:</label>
            <select name="tipo-risposta[]" onchange="mostraOpzioni(this)" form="invio">
                <option value="chiusa">Chiusa</option>
                <option value="aperta">Aperta</option>
            </select>


            <div class="opzioni-risposta">
                <label for="opzioni-risposta">Opzioni di risposta:</label><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" class="opzione" id="opzione1" placeholder="opzione 1" required
                    form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" class="opzione" id="opzione2" placeholder="opzione 2" required
                    form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" class="opzione" id="opzione3" placeholder="opzione 3" required
                    form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" class="opzione" id="opzione4" placeholder="opzione 4" required
                    form="invio"><br><br>
            </div>

            <div class="testo-risposta" style="display:none">
                <label for="risposta">Risposta:</label>
                <textarea name="risposta[]" disabled></textarea>
            </div>

            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
            </div>
        </div>
        <br>


        <!-- <div id="domande-container">
            <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
        </div>

        <button type="submit" form="invio">Invia</button> -->


        <form id="domande-form">
            <div id="domande-container"></div>
            <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
            <button type="submit">Invia</button>
        </form>

    </form>


    <template id="domanda-template">

        <br>
        <div class="domanda">
            <label for="testoDomanda">Domanda:</label>
            <input type="text" name="testoDomanda[]" required form="invio">

            <label for="punteggioDomanda">Punteggio:</label>
            <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                placeholder="Inserire punteggio" min=0 max=10 form="invio"> <br><br>

            <label for="tipo-risposta">Tipo di risposta:</label>
            <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
                <option value="chiusa">Chiusa</option>
                <option value="aperta">Aperta</option>
            </select>




            <div class="opzioni-risposta">
                <label for="opzioni-risposta">Opzioni di risposta:</label><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" id="opzione1" placeholder="opzione 1" required form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" id="opzione2" placeholder="opzione 2" required form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" id="opzione3" placeholder="opzione 3" required form="invio"><br><br>

                <input type="radio" disabled></input>
                <input type="text" name="opzione[]" id="opzione4" placeholder="opzione 4" required form="invio"><br><br>
            </div>


            <div class="testo-risposta" style="display:none">
                <label for="risposta">Risposta:</label>
                <textarea name="risposta[]" disabled></textarea>
            </div>

            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn" onclick="eliminaDomanda(this)">Remove</button>
            </div>
        </div>

    </template>


</body>

</html>