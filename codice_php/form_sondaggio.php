<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Domande e risposte</title>
</head>

<body>


    <form action="sondaggio.php" method="post" id="submit">

        <div class="domanda">
            <label for="testoDomanda">Domanda:</label>
            <input type="text" name="testoDomanda[]" required>

            <label for="punteggioDomanda">Punteggio:</label>
            <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                placeholder="Inserire punteggio" min=0 max=10>


            <label for="tipo-risposta">Tipo di risposta:</label>
            <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
                <option value="chiusa">Chiusa</option>
                <option value="aperta">Aperta</option>
            </select>


            <div class="opzioni-risposta">
                <label for="opzioni-risposta">Opzioni di risposta:</label>
                <input type="text" name="opzione[]" placeholder="opzione 1" required>
                <input type="text" name="opzione[]" placeholder="opzione 2" required>
                <input type="text" name="opzione[]" placeholder="opzione 3" required>
                <input type="text" name="opzione[]" placeholder="opzione 4" required>
            </div>

            <div class="testo-risposta" style="display:none">
                <label for="risposta">Risposta:</label>
                <textarea name="risposta[]" disabled></textarea>
            </div>

            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn">Remove</button>
            </div>
        </div>
        <br>


        <form id="domande-form" >
            <div id="domande-container"></div>
            <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
        </form>


        <button type="submit" form="submit">Invia</button>

    </form>


    <template id="domanda-template">

        <br>
        <div class="domanda">
            <label for="testoDomanda">Domanda:</label>
            <input type="text" name="testoDomanda[]" required>

            <label for="punteggioDomanda">Punteggio:</label>
            <input type="number" id="punteggioDomanda" name="punteggioDomanda[]" value=0
                placeholder="Inserire punteggio" min=0 max=10>

            <label for="tipo-risposta">Tipo di risposta:</label>
            <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
                <option value="chiusa">Chiusa</option>
                <option value="aperta">Aperta</option>
            </select>



            <div class="opzioni-risposta">
                <label for="opzioni-risposta">Opzioni di risposta:</label>
                <input type="text" name="opzione[]" placeholder="opzione 1" required>
                <input type="text" name="opzione[]" placeholder="opzione 2" required>
                <input type="text" name="opzione[]" placeholder="opzione 3" required>
                <input type="text" name="opzione[]" placeholder="opzione 4" required>
            </div>

            <div class="testo-risposta" style="display:none">
                <label for="risposta">Risposta:</label>
                <textarea name="risposta[]"></textarea>
            </div>
            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn" >Remove</button>
            </div>
        </div>
        <br>
    </template>



    <script>
        function mostraOpzioni(select) {
            var opzioniRisposta = select.parentNode.querySelector('.opzioni-risposta');
            var testoRisposta = select.parentNode.querySelector('.testo-risposta');

            if (select.value === 'chiusa') {
                opzioniRisposta.style.display = 'block';
                testoRisposta.style.display = 'none';
            } else if(select.value === 'aperta'){
                opzioniRisposta.style.display = 'none';
                testoRisposta.style.display = 'block';
            }
        }


        function aggiungiDomanda() {
            var template = document.querySelector('#domanda-template');
            var container = document.querySelector('#domande-container');
            var clone = template.content.cloneNode(true);
            container.appendChild(clone);


            var removeBtns = container.getElementsByClassName("remove_item_btn");
            for (var i = 0; i < removeBtns.length; i++) {
                removeBtns[i].addEventListener("click", function () {
                    this.parentNode.parentNode.remove();
                });
            }
        }


    </script>

    
</body>

</html>