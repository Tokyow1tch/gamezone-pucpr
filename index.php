<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>GameZone</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>GAMEZONE</h1>
        <p>Seu universo gamer começa aqui!</p>
    </header>

    <main class="container">
        <h2>Bem-vindo à GameZone</h2>
        <p>Explore nosso catálogo de jogos.</p>

        <?php if (isset($_SESSION["usuario_id"])): ?>
            <a class="botao" href="jogos/listar.php">Acessar catálogo</a>
            <a class="botao secundario" href="logout.php">Sair</a>
        <?php else: ?>
            <a class="botao" href="login.php">Entrar</a>
            <a class="botao secundario" href="cadastro.php">Cadastrar</a>
        <?php endif; ?>
    </main>
</body>
</html>