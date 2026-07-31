let ID_ANUNCIO_ATUAL = null;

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
    ID_ANUNCIO_ATUAL = parseInt(parametros.get('id'), 10);

    if (ID_ANUNCIO_ATUAL > 0) {
        await carregarInfoAnuncio(ID_ANUNCIO_ATUAL);
        await renderizarInteresses();
    } else {
        document.getElementById('titulo-interesses').textContent = 'Anúncio inválido.';
    }
});

async function carregarInfoAnuncio(id) {
    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/detalhe-anuncio.php?id=' + id);
        const res = await resposta.json();
        if (res.sucesso && res.anuncio) {
            document.getElementById('titulo-interesses').textContent =
                `Interesses recebidos - ${res.anuncio.marca} ${res.anuncio.modelo} ${res.anuncio.ano}`;
        }
    } catch (e) {
        console.error('Erro ao carregar título do anúncio:', e);
    }
}

async function renderizarInteresses() {
    const corpoTabela = document.getElementById('corpo-tabela-interesses');
    const mensagemVazio = document.getElementById('mensagem-vazio');

    corpoTabela.innerHTML = '';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/interesses-anuncio.php?idAnuncio=' + ID_ANUNCIO_ATUAL);
        const res = await resposta.json();

        if (res.sucesso && Array.isArray(res.interesses)) {
            const lista = res.interesses;

            if (lista.length === 0) {
                mensagemVazio.style.display = 'block';
                return;
            }
            mensagemVazio.style.display = 'none';

            lista.forEach(interesse => {
                const linha = document.createElement('tr');

                const tdNome = document.createElement('td');
                tdNome.textContent = interesse.nome;

                const tdTel = document.createElement('td');
                tdTel.textContent = interesse.telefone;

                const tdMsg = document.createElement('td');
                tdMsg.textContent = interesse.mensagem;

                const tdAcoes = document.createElement('td');
                tdAcoes.className = 'acoes-tabela';

                const btnExcluir = document.createElement('button');
                btnExcluir.type = 'button';
                btnExcluir.className = 'btn-excluir';
                btnExcluir.textContent = 'Excluir';
                btnExcluir.addEventListener('click', () => excluirInteresse(interesse.id));

                tdAcoes.appendChild(btnExcluir);

                linha.appendChild(tdNome);
                linha.appendChild(tdTel);
                linha.appendChild(tdMsg);
                linha.appendChild(tdAcoes);

                corpoTabela.appendChild(linha);
            });
        } else {
            mensagemVazio.style.display = 'block';
        }
    } catch (e) {
        console.error('Erro ao buscar interesses:', e);
        mensagemVazio.textContent = 'Erro ao carregar mensagens de interesse.';
        mensagemVazio.style.display = 'block';
    }
}

async function excluirInteresse(id) {
    const confirmar = confirm('Tem certeza que deseja excluir esta mensagem de interesse?');
    if (!confirmar) return;

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/excluir-interesse.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id })
        });

        const res = await resposta.json();

        if (res.sucesso) {
            await renderizarInteresses();
        } else {
            alert(res.erro || 'Erro ao excluir mensagem.');
        }
    } catch (e) {
        console.error('Erro ao excluir interesse:', e);
        alert('Erro ao se comunicar com o servidor.');
    }
}
