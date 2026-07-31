async function checarSessao() {
    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/check-session.php');
        const dados = await resposta.json();
        return dados;
    } catch (e) {
        console.error('Erro ao verificar sessão:', e);
        return { logado: false, usuario: null };
    }
}

// Chamar no início de páginas restritas: se não estiver logado no PHP, redireciona para login.html
async function protegerPagina() {
    const status = await checarSessao();
    if (!status.logado) {
        window.location.href = CAMINHO_BASE + 'login.html';
    }
    return status.usuario;
}

// Encerra a sessão no servidor PHP e redireciona para a página principal
async function fazerLogoff() {
    try {
        await fetch(CAMINHO_BASE + 'php/api/logout.php', { method: 'POST' });
    } catch (e) {
        console.error('Erro ao encerrar sessão:', e);
    }
    window.location.href = CAMINHO_BASE + 'index.html';
}
