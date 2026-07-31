document.addEventListener('DOMContentLoaded', async () => {
    const usuario = await protegerPagina();

    if (usuario && usuario.nome) {
        document.getElementById('boas-vindas').textContent = `Bem-vindo(a), ${usuario.nome}`;
    }

    const btnLogoff = document.getElementById('link-logoff');
    if (btnLogoff) {
        btnLogoff.addEventListener('click', (evento) => {
            evento.preventDefault();
            fazerLogoff();
        });
    }
});
