
//LOCALIZAÇÃO

document.addEventListener('DOMContentLoaded', () => {
    const direction = document.getElementById('map-link');

    if (direction) {
        direction.addEventListener('click', (event) => {
            event.preventDefault(); 
            if ('geolocation' in navigator) {
                navigator.geolocation.getCurrentPosition(position => {
                    const url = `https://www.google.com/maps/dir/${position.coords.latitude},${position.coords.longitude}/Master+D+Lisboa,+R.+De+Dona+Estef%C3%A2nia+84+-+A,+1000-158+Lisboa/`;
                    window.open(url, '_blank');
                }, error => {
                    console.log('Denied by the user', error.code);
                });
            } else {
                console.log('Geolocation not supported');
            }
        });
    } else {
        console.error('Elemento com ID "map-link" não encontrado!');
    }
});


// NOTICIAS


function carregar() {
    var url = 'https://news.google.com/rss?h1=pt-PT&g1=PT&ceid=PT:pt-150';

    $.ajax({
        url: 'https://api.rss2json.com/v1/api.json?rss_url=' + url,
        type: 'GET',
        success: function(data) {
            objeto_json = eval(data);

            // ler o conteúdo

            var frase = '';
            for(i=0; i<objeto_json.items.length; i++) {
                frase = frase + 'Título: <b>' + objeto_json.items[i].title + '</b><br>';
                frase = frase + objeto_json.items[i].description + '<br>';
            }

            $("#caixa").html(frase);
        },

        error: function (xhr, status) {
            alert('Ocorreu um erro!');
        }
    });
}

// REGISTO

function validarFormulario() {
    // TELEMÓVEL

    var telemovel = document.formulario.telemovel.value;

    if (isNaN(telemovel)) {
        alert("O número inserido não está correto.");
        return false;
    }

    if (telemovel.length != 9) {
        alert("O número de telemovel deverá conter 9 dígitos.");
        return false;
    }

    if (!telemovel.startsWith(9)) {
        alert("Telemóvel não começa com 9.");
        return false;
    }

    //IDADE

    var idade = document.formulario.idade.value;

    if (isNaN(idade)) {
        alert("Idade não é um número.");
        return false;
    }

    if (idade < 18) {
        alert("O preenchimento deste formulário requer que se tenha 18 anos ou mais.");
        return false;
    }

    //E-MAIL

    var email = document.formulario.email.value;

    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!re.test(String(email).toLowerCase())) {
        alert("Email inválido!!");
        return false;
    }

    alert("Obrigado pelo prenchimento do formulário. Todos os campos foram preenchidos corretamente.");
    return false;
}



// ORÇAMENTO

function calcularorcamento() {
    var orcamentoTotal = 0;
    var precoTipopagina = 0;

    precoTipopagina = +document.getElementById('tipopagina').value;
    document.getElementById('valor-tipopagina').value = precoTipopagina;

    var form = document.getElementById('checkboxGroup');
    var contar = 0;
    var somaPaginas = 0;

    for (i = 0; i < form.elements.length; i++) {
        var element = form.elements[i];
        if(element.type === 'checkbox' && element.checked) {
            contar++;
            somaPaginas += parseInt(element.value);
        }
    }

    var prazo = +document.getElementById('prazo').value;
    var desconto = 1;
    if(prazo > 0) {
        switch (prazo){
            case 1:
                desconto *=.95;
                break;
            case 2:
                desconto *= .9;
                break;
            case 3:
                desconto *= .85;
                break;
            default:
                desconto*= .8;
                break;
        }
    }

    const result = document.getElementById("resultado");
    orcamentoTotal = (precoTipopagina + somaPaginas) * desconto;
    result.innerHTML = `Número de páginas selecionadas: ${contar}. <br> Valor total da soma a adicionar ao orçamento: ${orcamentoTotal}.`;

}




