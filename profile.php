<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="perfil-container">
        <!-- Caminho da imagem -->
        <img src="img/profile.jpg" alt="Minha foto" class="foto-perfil">

        <!-- Dados do perfil -->
        <h2 id="nome">Ednardo Filho</h2>
        <p id="email" class="email">ednardo@email.com</p>
        <p id="bio" class="bio">Apaixonado por tecnologias e design de interfaces.</p>

        <!-- Botões -->
        <button onclick="editarNome()">Editar nome</button>
        <button onclick="editarEmail()">Editar e-mail</button>
        <button onclick="editarBio()">Editar biografia</button>
    </div>

    <script>
        function editarNome() {
            const nome = document.getElementById("nome");
            const novoNome = prompt("Digite o seu novo nome:");
            if (novoNome) nome.textContent = novoNome;
        }

        function editarEmail() {
            const email = document.getElementById("email");
            const novoEmail = prompt("Digite o seu novo e-mail:");
            if (novoEmail) email.textContent = novoEmail;
        }

        function editarBio() {
            const bio = document.getElementById("bio");
            const novaBio = prompt("Atualize sua biografia:");
            if (novaBio) bio.textContent = novaBio;
        }
    </script>
</body>
</html>