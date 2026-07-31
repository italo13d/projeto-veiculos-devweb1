document.addEventListener('DOMContentLoaded', () => {
    carregarMarcas();
    executarBusca();

    document.getElementById('marca').addEventListener('change', async () => {
        await carregarModelos();
        await carregarCidades();
        executarBusca();
    });

    document.getElementById('modelo').addEventListener('change', async () => {
        await carregarCidades();
        executarBusca();
    });

    document.getElementById('cidade').addEventListener('change', executarBusca);
    document.getElementById('btn-buscar').addEventListener('click', executarBusca);
});

// Carrega a lista de marcas disponíveis
async function carregarMarcas() {
    const select = document.getElementById('marca');
    select.innerHTML = '<option value="">Todas</option>';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/marcas.php');
        const res = await resposta.json();

        if (res.sucesso && Array.isArray(res.marcas)) {
            res.marcas.forEach(marca => {
                const opcao = document.createElement('option');
                opcao.value = marca;
                opcao.textContent = marca;
                select.appendChild(opcao);
            });
        }
    } catch (e) {
        console.error('Erro ao carregar marcas:', e);
    }
}

// Carrega a lista de modelos baseada na marca selecionada
async function carregarModelos() {
    const marca = document.getElementById('marca').value;
    const select = document.getElementById('modelo');
    select.innerHTML = '<option value="">Todos</option>';

    try {
        const url = CAMINHO_BASE + 'php/api/modelos.php' + (marca ? '?marca=' + encodeURIComponent(marca) : '');
        const resposta = await fetch(url);
        const res = await resposta.json();

        if (res.sucesso && Array.isArray(res.modelos)) {
            res.modelos.forEach(modelo => {
                const opcao = document.createElement('option');
                opcao.value = modelo;
                opcao.textContent = modelo;
                select.appendChild(opcao);
            });
        }
    } catch (e) {
        console.error('Erro ao carregar modelos:', e);
    }
}

// Carrega a lista de cidades baseada na marca e modelo selecionados
async function carregarCidades() {
    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const select = document.getElementById('cidade');
    select.innerHTML = '<option value="">Todas</option>';

    try {
        const params = new URLSearchParams();
        if (marca) params.append('marca', marca);
        if (modelo) params.append('modelo', modelo);

        const url = CAMINHO_BASE + 'php/api/cidades.php?' + params.toString();
        const resposta = await fetch(url);
        const res = await resposta.json();

        if (res.sucesso && Array.isArray(res.cidades)) {
            res.cidades.forEach(cidade => {
                const opcao = document.createElement('option');
                opcao.value = cidade;
                opcao.textContent = cidade;
                select.appendChild(opcao);
            });
        }
    } catch (e) {
        console.error('Erro ao carregar cidades:', e);
    }
}

// Executa a requisição de busca via AJAX para a API PHP
async function executarBusca() {
    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const cidade = document.getElementById('cidade').value;

    const params = new URLSearchParams();
    if (marca) params.append('marca', marca);
    if (modelo) params.append('modelo', modelo);
    if (cidade) params.append('cidade', cidade);

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/busca.php?' + params.toString());
        const res = await resposta.json();

        if (res.sucesso) {
            renderizarCards(res.anuncios);
        } else {
            console.error('Erro na busca:', res.erro);
            renderizarCards([]);
        }
    } catch (e) {
        console.error('Erro na requisição de busca:', e);
        renderizarCards([]);
    }
}

// Renderiza a lista de cards de veículos na tela (prevenindo XSS via textContent)
function renderizarCards(lista) {
    const container = document.getElementById('container-cards');
    const mensagemVazio = document.getElementById('mensagem-vazio');
    container.innerHTML = '';

    if (!lista || lista.length === 0) {
        mensagemVazio.style.display = 'block';
        return;
    }
    mensagemVazio.style.display = 'none';

    lista.forEach(veiculo => {
        const article = document.createElement('article');
        article.className = 'card-anuncio';

        const img = document.createElement('img');
        img.src = CAMINHO_BASE + veiculo.foto;
        img.alt = `${veiculo.marca} ${veiculo.modelo}`;

        const divInfo = document.createElement('div');
        divInfo.className = 'info';

        const h3 = document.createElement('h3');
        h3.textContent = `${veiculo.marca} ${veiculo.modelo} ${veiculo.ano}`;

        const spanLocal = document.createElement('span');
        spanLocal.className = 'local';
        spanLocal.textContent = `${veiculo.cidade} - ${veiculo.estado}`;

        const spanPreco = document.createElement('span');
        spanPreco.className = 'preco';
        spanPreco.textContent = `R$ ${parseFloat(veiculo.valor).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;

        divInfo.appendChild(h3);
        divInfo.appendChild(spanLocal);
        divInfo.appendChild(spanPreco);

        const linkDetalhe = document.createElement('a');
        linkDetalhe.href = `veiculo-detalhe.html?id=${veiculo.id}`;
        linkDetalhe.className = 'btn-detalhe';
        linkDetalhe.textContent = 'Ver detalhes';

        article.appendChild(img);
        article.appendChild(divInfo);
        article.appendChild(linkDetalhe);

        container.appendChild(article);
    });
}
