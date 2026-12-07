<?php
require_once "../includes/protecao.php";
require_once "../conexao.php";

$sql = "SELECT jogos.*, categorias.nome AS categoria
        FROM jogos
        INNER JOIN categorias
        ON jogos.categoria_id = categorias.id
        ORDER BY jogos.id DESC";

$jogos = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Catálogo - GameZone</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>GAMEZONE</h1>
        <p>Olá, <?= htmlspecialchars($_SESSION["usuario_nome"]) ?>!</p>
    </header>

    <main class="container">
        <h2>Catálogo de jogos</h2>

        <a class="botao" href="adicionar.php">Adicionar jogo</a>
        <a class="botao secundario" href="../logout.php">Sair</a>

        <div class="catalogo">
            <?php foreach ($jogos as $jogo): ?>
                <article class="jogo">
                    <h3><?= htmlspecialchars($jogo["nome"]) ?></h3>
                    <p><strong>Plataforma:</strong>
                        <?= htmlspecialchars($jogo["plataforma"]) ?></p>
                    <p><strong>Categoria:</strong>
                        <?= htmlspecialchars($jogo["categoria"]) ?></p>
                    <p><?= htmlspecialchars($jogo["descricao"]) ?></p>

                    <a href="editar.php?id=<?= $jogo["id"] ?>">Editar</a>

                    <form method="POST" action="excluir.php"
                          onsubmit="return confirm('Deseja excluir este jogo?')">
                        <input type="hidden" name="id" value="<?= $jogo["id"] ?>">
                        <button type="submit" class="perigo">Excluir</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>

        <a href="../index.php">Voltar ao início</a>
    </main>
</body>
</html>