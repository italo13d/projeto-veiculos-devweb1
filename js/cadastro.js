document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form-cadastro').addEventListener('submit', processarCadastro);
});

async function processarCadastro(evento) {
    evento.preventDefault();

    const nome = document.getElementById('nome').value;
    const cpf = document.getElementById('cpf').value;
    const email = document.getElementById('email').value;
    const senha = document.getElementById('senha').value;
    const telefone = document.getElementById('telefone').value;

    let valido = true;

    if (!campoPreenchido(nome)) {
        mostrarErro('nome', 'Informe seu nome completo.');
        valido = false;
    } else {
        limparErro('nome');
    }

    if (!validarCPF(cpf)) {
        mostrarErro('cpf', 'CPF inválido. Digite os 11 números.');
        valido = false;
    } else {
        limparErro('cpf');
    }

    if (!validarEmail(email)) {
        mostrarErro('email', 'Informe um e-mail válido.');
        valido = false;
    } else {
        limparErro('email');
    }

    if (senha.length < 6) {
        mostrarErro('senha', 'A senha deve ter pelo menos 6 caracteres.');
        valido = false;
    } else {
        limparErro('senha');
    }

    if (!validarTelefone(telefone)) {
        mostrarErro('telefone', 'Informe um telefone válido (DDD + número).');
        valido = false;
    } else {
        limparErro('telefone');
    }

    if (!valido) return;

    const mensagemEnvio = document.getElementById('mensagem-envio');
    mensagemEnvio.innerHTML = '';

    try {
        const resposta = await fetch(CAMINHO_BASE + 'php/api/cadastro.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                nome: nome.trim(),
                cpf: cpf.trim(),
                email: email.trim(),
                senha: senha,
                telefone: telefone.trim()
            })
        });

        const res = await resposta.json();

        if (res.sucesso) {
            mensagemEnvio.innerHTML =
                '<p class="mensagem-sucesso">Cadastro realizado com sucesso! Redirecionando para o login...</p>';

            setTimeout(() => {
                window.location.href = CAMINHO_BASE + 'login.html';
            }, 1500);
        } else {
            mensagemEnvio.innerHTML = `<p class="mensagem-erro-login">${res.erro || 'Erro ao realizar cadastro.'}</p>`;
        }
    } catch (e) {
        console.error('Erro na requisição de cadastro:', e);
        mensagemEnvio.innerHTML = '<p class="mensagem-erro-login">Erro ao se comunicar com o servidor.</p>';
    }
}
