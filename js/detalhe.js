let VEICULO_ID = null;

document.addEventListener('DOMContentLoaded', async () => {
    const parametros = new URLSearchParams(window.location.search);
    VEICULO_ID = parseInt(parametros.get('id'), 10);

    if (VEICULO_ID > 0) {
        await carregarDetalhesVeiculo(VEICULO_ID);
    } else {
        document.getElementById('detalhe-veiculo').innerHTML = '<p style="padding: 1rem;">Anúncio inválido.</p>';
    }

    document.getElementById('form-interesse').addEventListener('submit', enviarInteresse);
});

async function carregarDetalhesVeiculo(id) {
    const container = document.getElementById('detalhe-veiculo');

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/detalhe-anuncio.php?id=' + id);
        const res = await resposta.json();

        if (res.sucesso && res.anuncio) {
            renderizarDetalhe(res.anuncio);
        } else {
            container.innerHTML = `<p style="padding: 1rem;">${res.erro || 'Anúncio não encontrado.'}</p>`;
        }
    } catch (e) {
        console.error('Erro ao carregar detalhes do veículo:', e);
        container.innerHTML = '<p style="padding: 1rem;">Erro ao carregar os dados do veículo.</p>';
    }
}

function renderizarDetalhe(veiculo) {
    const container = document.getElementById('detalhe-veiculo');
    container.innerHTML = '';

    const divGaleria = document.createElement('div');
    divGaleria.className = 'galeria-veiculo';

    const imgPrincipal = document.createElement('img');
    imgPrincipal.className = 'foto-principal';
    imgPrincipal.src = CAMINHO_BASE + (veiculo.fotos[0] || veiculo.foto);
    imgPrincipal.alt = `${veiculo.marca} ${veiculo.modelo}`;
    divGaleria.appendChild(imgPrincipal);

    if (veiculo.fotos && veiculo.fotos.length > 1) {
        const divMiniaturas = document.createElement('div');
        divMiniaturas.className = 'miniaturas-galeria';

        veiculo.fotos.forEach((foto, idx) => {
            const thumb = document.createElement('img');
            thumb.src = CAMINHO_BASE + foto;
            thumb.alt = `Foto ${idx + 1} de ${veiculo.marca} ${veiculo.modelo}`;
            if (idx === 0) thumb.classList.add('ativa');

            thumb.addEventListener('click', () => {
                imgPrincipal.src = CAMINHO_BASE + foto;
                divMiniaturas.querySelectorAll('img').forEach(img => img.classList.remove('ativa'));
                thumb.classList.add('ativa');
            });

            divMiniaturas.appendChild(thumb);
        });

        divGaleria.appendChild(divMiniaturas);
    }

    const divInfo = document.createElement('div');
    divInfo.className = 'info';

    const h2 = document.createElement('h2');
    h2.textContent = `${veiculo.marca} ${veiculo.modelo} ${veiculo.ano}`;

    const pCor = document.createElement('p');
    pCor.innerHTML = `<strong>Cor:</strong> ${escapeHtml(veiculo.cor)}`;

    const pKm = document.createElement('p');
    pKm.innerHTML = `<strong>Quilometragem:</strong> ${parseFloat(veiculo.km).toLocaleString('pt-BR')} km`;

    const pLocal = document.createElement('p');
    pLocal.innerHTML = `<strong>Cidade:</strong> ${escapeHtml(veiculo.cidade)} - ${escapeHtml(veiculo.estado)}`;

    const pDesc = document.createElement('p');
    pDesc.innerHTML = `<strong>Descrição:</strong> ${escapeHtml(veiculo.descricao)}`;

    const spanPreco = document.createElement('span');
    spanPreco.className = 'preco';
    spanPreco.textContent = `R$ ${parseFloat(veiculo.valor).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;

    divInfo.appendChild(h2);
    divInfo.appendChild(pCor);
    divInfo.appendChild(pKm);
    divInfo.appendChild(pLocal);
    divInfo.appendChild(pDesc);
    divInfo.appendChild(spanPreco);

    container.appendChild(divGaleria);
    container.appendChild(divInfo);
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

async function enviarInteresse(evento) {
    evento.preventDefault();

    const nome = document.getElementById('nome').value;
    const telefone = document.getElementById('telefone').value;
    const mensagem = document.getElementById('mensagem').value;

    let valido = true;

    if (!campoPreenchido(nome)) {
        mostrarErro('nome', 'Informe seu nome.');
        valido = false;
    } else {
        limparErro('nome');
    }

    if (!validarTelefone(telefone)) {
        mostrarErro('telefone', 'Informe um telefone válido (DDD + número).');
        valido = false;
    } else {
        limparErro('telefone');
    }

    if (!campoPreenchido(mensagem)) {
        mostrarErro('mensagem', 'Escreva uma mensagem.');
        valido = false;
    } else {
        limparErro('mensagem');
    }

    if (!valido || !VEICULO_ID) return;

    const mensagemEnvio = document.getElementById('mensagem-envio');
    mensagemEnvio.innerHTML = '';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/interesse.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                idAnuncio: VEICULO_ID,
                nome: nome.trim(),
                telefone: telefone.trim(),
                mensagem: mensagem.trim()
            })
        });

        const res = await resposta.json();

        if (res.sucesso) {
            mensagemEnvio.innerHTML =
                '<p class="mensagem-sucesso">Interesse enviado com sucesso! O anunciante poderá ver sua mensagem.</p>';
            document.getElementById('form-interesse').reset();
        } else {
            mensagemEnvio.innerHTML = `<p class="mensagem-erro-login">${res.erro || 'Erro ao enviar interesse.'}</p>`;
        }
    } catch (e) {
        console.error('Erro ao enviar interesse:', e);
        mensagemEnvio.innerHTML = '<p class="mensagem-erro-login">Erro ao se comunicar com o servidor.</p>';
    }
}
