// const quer dizer referencia fixa, para resultados que nao mudam
//“pega” os elementos do HTML, aqui basicamente esta guardando esses elementos em variaveis do JS
const btnCalcularFrete = document.getElementById('btnCalcularFrete');
const inputCep = document.getElementById('cepFrete');
const resultadoFrete = document.getElementById('resultadoFrete');


//trim remove os espaços extras no começp e no fim " 95863000 ".trim() → "95863000"
btnCalcularFrete.addEventListener('click', function () {
    const cep = inputCep.value.trim();

    // validação básica no front
    if (cep === '') {
        resultadoFrete.innerHTML = `
            <div class="alert alert-warning">
                Informe um CEP.
            </div>
        `;
        return;
    }

    resultadoFrete.innerHTML = `
        <div class="alert alert-info">
            Calculando frete...
        </div>
    `;

      fetch('/loja-carros/actions/calcular_frete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'cep=' + encodeURIComponent(cep)
    })
    .then(response => response.json())
    .then(dados => {
        console.log(dados);

        if (dados.erro) {
            resultadoFrete.innerHTML = `
                <div class="alert alert-danger">
                    ${dados.erro}
                </div>
            `;
            return;
        }

        let html = `<div class="row g-3">`;

        dados.opcoes.forEach(opcao => {
            const selecionado = opcao.id === dados.selecionado;

            html += `
                <div class="col-md-6">
                    <div class="card ${selecionado ? 'border-success' : ''}">
                        <div class="card-body">
                            <h5 class="card-title">${opcao.nome}</h5>

                            <p class="card-text">
                                <strong>R$ ${opcao.valor.toFixed(2)}</strong><br>
                                Prazo: ${opcao.prazo} dias
                            </p>

                            ${selecionado ? `
                                <span class="badge bg-success">
                                    Selecionado automaticamente
                                </span>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        html += `</div>`;
        resultadoFrete.innerHTML = html;
    })
    .catch(() => {
        resultadoFrete.innerHTML = `
            <div class="alert alert-danger">
                Erro ao calcular frete.
            </div>
        `;
    });

});
