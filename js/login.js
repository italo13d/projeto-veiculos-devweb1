document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form-login').addEventListener('submit', processarLogin);
});

async function processarLogin(evento) {
    evento.preventDefault();

    const email = document.getElementById('email').value;
    const senha = document.getElementById('senha').value;

    let valido = true;

    if (!validarEmail(email)) {
        mostrarErro('email', 'Informe um e-mail válido.');
        valido = false;
    } else {
        limparErro('email');
    }

    if (!campoPreenchido(senha)) {
        mostrarErro('senha', 'Informe sua senha.');
        valido = false;
    } else {
        limparErro('senha');
    }

    if (!valido) return;

    const mensagemEnvio = document.getElementById('mensagem-envio');
    mensagemEnvio.innerHTML = '';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                email: email.trim(),
                senha: senha
            })
        });

        const res = await resposta.json();

        if (res.sucesso) {
            window.location.href = CAMINHO_BASE + 'restrita/dashboard.html';
        } else {
            mensagemEnvio.innerHTML = `<p class="mensagem-erro-login">${res.erro || 'E-mail ou senha incorretos.'}</p>`;
        }
    } catch (e) {
        console.error('Erro no login:', e);
        mensagemEnvio.innerHTML = '<p class="mensagem-erro-login">Erro ao se comunicar com o servidor.</p>';
    }
}
