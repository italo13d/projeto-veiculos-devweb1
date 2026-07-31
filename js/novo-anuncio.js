document.addEventListener('DOMContentLoaded', async () => {
    await protegerPagina();

    const btnLogoff = document.getElementById('link-logoff');
    if (btnLogoff) {
        btnLogoff.addEventListener('click', (evento) => {
            evento.preventDefault();
            fazerLogoff();
        });
    }

    document.getElementById('form-novo-anuncio').addEventListener('submit', processarNovoAnuncio);
});

async function processarNovoAnuncio(evento) {
    evento.preventDefault();

    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const ano = document.getElementById('ano').value;
    const cor = document.getElementById('cor').value;
    const km = document.getElementById('km').value;
    const descricao = document.getElementById('descricao').value;
    const valor = document.getElementById('valor').value;
    const estado = document.getElementById('estado').value;
    const cidade = document.getElementById('cidade').value;
    const inputFotos = document.getElementById('fotos');

    let valido = true;

    if (!campoPreenchido(marca)) { mostrarErro('marca', 'Informe a marca.'); valido = false; } else limparErro('marca');
    if (!campoPreenchido(modelo)) { mostrarErro('modelo', 'Informe o modelo.'); valido = false; } else limparErro('modelo');
    if (!ano || ano < 1950 || ano > 2026) { mostrarErro('ano', 'Informe um ano válido.'); valido = false; } else limparErro('ano');
    if (!campoPreenchido(cor)) { mostrarErro('cor', 'Informe a cor.'); valido = false; } else limparErro('cor');
    if (km === '' || km < 0) { mostrarErro('km', 'Informe a quilometragem.'); valido = false; } else limparErro('km');
    if (!campoPreenchido(descricao)) { mostrarErro('descricao', 'Escreva uma descrição.'); valido = false; } else limparErro('descricao');
    if (valor === '' || valor <= 0) { mostrarErro('valor', 'Informe um valor válido.'); valido = false; } else limparErro('valor');
    if (!estado) { mostrarErro('estado', 'Selecione o estado.'); valido = false; } else limparErro('estado');
    if (!campoPreenchido(cidade)) { mostrarErro('cidade', 'Informe a cidade.'); valido = false; } else limparErro('cidade');

    if (inputFotos.files.length < 3) {
        mostrarErro('fotos', 'Selecione no mínimo 3 fotos do veículo.');
        valido = false;
    } else {
        limparErro('fotos');
    }

    if (!valido) return;

    const mensagemEnvio = document.getElementById('mensagem-envio');
    mensagemEnvio.innerHTML = '<p class="mensagem-sucesso">Enviando fotos e cadastrando anúncio...</p>';

    const formData = new FormData();
    formData.append('marca', marca.trim());
    formData.append('modelo', modelo.trim());
    formData.append('ano', ano);
    formData.append('cor', cor.trim());
    formData.append('km', km);
    formData.append('descricao', descricao.trim());
    formData.append('valor', valor);
    formData.append('estado', estado);
    formData.append('cidade', cidade.trim());

    for (let i = 0; i < inputFotos.files.length; i++) {
        formData.append('fotos[]', inputFotos.files[i]);
    }

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/novo-anuncio.php', {
            method: 'POST',
            body: formData
        });

        const res = await resposta.json();

        if (res.sucesso) {
            window.location.href = 'meus-anuncios.html';
        } else {
            mensagemEnvio.innerHTML = `<p class="mensagem-erro-login">${res.erro || 'Erro ao cadastrar anúncio.'}</p>`;
        }
    } catch (e) {
        console.error('Erro ao cadastrar novo anúncio:', e);
        mensagemEnvio.innerHTML = '<p class="mensagem-erro-login">Erro ao se comunicar com o servidor.</p>';
    }
}
