document.addEventListener('DOMContentLoaded', async () => {
    await protegerPagina();

    const btnLogoff = document.getElementById('link-logoff');
    if (btnLogoff) {
        btnLogoff.addEventListener('click', (evento) => {
            evento.preventDefault();
            fazerLogoff();
        });
    }

    await renderizarMeusAnuncios();
});

async function renderizarMeusAnuncios() {
    const corpoTabela = document.getElementById('corpo-tabela-anuncios');
    const mensagemVazio = document.getElementById('mensagem-vazio');

    corpoTabela.innerHTML = '';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/meus-anuncios.php');
        const res = await resposta.json();

        if (res.sucesso && Array.isArray(res.anuncios)) {
            const meusAnuncios = res.anuncios;

            if (meusAnuncios.length === 0) {
                mensagemVazio.style.display = 'block';
                return;
            }
            mensagemVazio.style.display = 'none';

            meusAnuncios.forEach(veiculo => {
                const linha = document.createElement('tr');

                const tdFoto = document.createElement('td');
                const img = document.createElement('img');
                img.src = CAMINHO_BASE + veiculo.foto;
                img.alt = `${veiculo.marca} ${veiculo.modelo}`;
                tdFoto.appendChild(img);

                const tdMarca = document.createElement('td');
                tdMarca.textContent = veiculo.marca;

                const tdModelo = document.createElement('td');
                tdModelo.textContent = veiculo.modelo;

                const tdAno = document.createElement('td');
                tdAno.textContent = veiculo.ano;

                const tdAcoes = document.createElement('td');
                tdAcoes.className = 'acoes-tabela';

                const linkVer = document.createElement('a');
                linkVer.href = `anuncio-detalhe.html?id=${veiculo.id}`;
                linkVer.className = 'btn-ver';
                linkVer.textContent = 'Ver';

                const linkInteresses = document.createElement('a');
                linkInteresses.href = `interesses.html?id=${veiculo.id}`;
                linkInteresses.className = 'btn-interesses';
                linkInteresses.textContent = 'Interesses';

                const btnExcluir = document.createElement('button');
                btnExcluir.type = 'button';
                btnExcluir.className = 'btn-excluir';
                btnExcluir.textContent = 'Excluir';
                btnExcluir.dataset.id = veiculo.id;
                btnExcluir.addEventListener('click', () => excluirAnuncio(veiculo.id));

                tdAcoes.appendChild(linkVer);
                tdAcoes.appendChild(linkInteresses);
                tdAcoes.appendChild(btnExcluir);

                linha.appendChild(tdFoto);
                linha.appendChild(tdMarca);
                linha.appendChild(tdModelo);
                linha.appendChild(tdAno);
                linha.appendChild(tdAcoes);

                corpoTabela.appendChild(linha);
            });
        } else {
            mensagemVazio.style.display = 'block';
        }
    } catch (e) {
        console.error('Erro ao listar meus anúncios:', e);
        mensagemVazio.textContent = 'Erro ao carregar seus anúncios.';
        mensagemVazio.style.display = 'block';
    }
}

async function excluirAnuncio(id) {
    const confirmar = confirm('Tem certeza que deseja excluir este anúncio? As fotos e mensagens de interesse associadas também serão excluídas.');
    if (!confirmar) return;

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/excluir-anuncio.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id })
        });

        const res = await resposta.json();

        if (res.sucesso) {
            await renderizarMeusAnuncios();
        } else {
            alert(res.erro || 'Erro ao excluir anúncio.');
        }
    } catch (e) {
        console.error('Erro ao excluir anúncio:', e);
        alert('Erro ao se comunicar com o servidor.');
    }
}
