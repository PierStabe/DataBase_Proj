<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Domande e risposte</title>
</head>
<body>


<div class="domanda">
        <label for="domanda">Domanda:</label>
        <input type="text" name="domanda[]" required>

        <label for="tipo-risposta">Tipo di risposta:</label>
        <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
            <option value="aperta">Aperta</option>
            <option value="chiusa">Chiusa</option>
        </select>

        <div class="opzioni-risposta" style="display:none">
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
    </div>

    <form id="domande-form">
        <div id="domande-container"></div>
        <button type="button" onclick="aggiungiDomanda()">Aggiungi domanda</button>
        <button type="submit">Invia</button>
    </form>



    
    
    <template id="domanda-template">
        <div class="domanda">
            <label for="domanda">Domanda:</label>
            <input type="text" name="domanda[]" required>
            
            <label for="tipo-risposta">Tipo di risposta:</label>
            <select name="tipo-risposta[]" onchange="mostraOpzioni(this)">
                <option value="aperta">Aperta</option>
                <option value="chiusa">Chiusa</option>
            </select>

            <div class="col-md-3 mb-3 d-grid">
                <button class="btn btn-danger remove_item_btn">Remove</button>
            </div>
            
            <div class="opzioni-risposta" style="display:none">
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
        </div>
    </template>





    
    <script>
        function mostraOpzioni(select) {
            var opzioniRisposta = select.parentNode.querySelector('.opzioni-risposta');
            var testoRisposta = select.parentNode.querySelector('.testo-risposta');
            
            if (select.value === 'aperta') {
                opzioniRisposta.style.display = 'none';
                testoRisposta.style.display = '';
            } else if (select.value === 'chiusa') {
                opzioniRisposta.style.display = '';
                testoRisposta.style.display = 'none';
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
