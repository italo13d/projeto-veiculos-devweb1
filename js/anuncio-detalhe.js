document.addEventListener('DOMContentLoaded', async () => {
    await protegerPagina();

    const btnLogoff = document.getElementById('link-logoff');
    if (btnLogoff) {
        btnLogoff.addEventListener('click', (evento) => {
            evento.preventDefault();
            fazerLogoff();
        });
    }

    const parametros = new URLSearchParams(window.location.search);
    const id = parseInt(parametros.get('id'), 10);

    if (id > 0) {
        await carregarDetalhesVeiculo(id);
    } else {
        document.getElementById('detalhe-veiculo').innerHTML = '<p style="padding: 1rem;">Anúncio inválido.</p>';
    }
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
        console.error('Erro ao carregar detalhe do anúncio:', e);
        container.innerHTML = '<p style="padding: 1rem;">Erro ao carregar dados do anúncio.</p>';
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
    pLocal.innerHTML = `<strong>Estado/Cidade:</strong> ${escapeHtml(veiculo.estado)} - ${escapeHtml(veiculo.cidade)}`;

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
