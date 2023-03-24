function mostraOpzioni(select) {

    var opzioniRisposta = select.parentNode.querySelector('.opzioni-risposta');
    var testoRisposta = select.parentNode.querySelector('.testo-risposta');

    var domanda = select.parentElement;

    var input = domanda.querySelector('#opzione1');
    var input2 = domanda.querySelector('#opzione2');
    var input3 = domanda.querySelector('#opzione3');
    var input4 = domanda.querySelector('#opzione4');

    if (select.value === 'chiusa') {
        opzioniRisposta.style.display = 'block';
        testoRisposta.style.display = 'none';

        input.setAttribute('required', '');
        input2.setAttribute('required', '');
        input3.setAttribute('required', '');
        input4.setAttribute('required', '');

    } else if (select.value === 'aperta') {
        opzioniRisposta.style.display = 'none';
        testoRisposta.style.display = 'block';

        input.removeAttribute('required');
        input2.removeAttribute('required');
        input3.removeAttribute('required');
        input4.removeAttribute('required');

    }

}




function aggiungiDomanda() {
    var template = document.querySelector('#domanda-template');
    var container = document.querySelector('#domande-container');
    var clone = template.content.cloneNode(true);
    container.appendChild(clone);

}



function eliminaDomanda(button) {
    button.parentNode.parentNode.remove();
}






$(document).ready(function() {
	$("#search-box").keyup(function() {
		$.ajax({
			type: "POST",
			url: "readCountry.php",
			data: 'keyword=' + $(this).val(),
			beforeSend: function() {
				$("#search-box").css("background", "#FFF url(LoaderIcon.gif) no-repeat 165px");
			},
			success: function(data) {
				$("#suggesstion-box").show();
				$("#suggesstion-box").html(data);
				$("#search-box").css("background", "#FFF");
			}
		});
	});
});
//To select a country name
function selectCountry(val) {
	$("#search-box").val(val);
	$("#suggesstion-box").hide();
}