<?php
require_once "../includes/protecao.php";
require_once "../conexao.php";

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $plataforma = trim($_POST["plataforma"]);
    $descricao = trim($_POST["descricao"]);
    $categoria = $_POST["categoria_id"];

    if ($nome && $plataforma && $categoria) {
        $sql = "INSERT INTO jogos (nome, plataforma, descricao, categoria_id)
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $plataforma, $descricao, $categoria]);

        header("Location: listar.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar jogo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="container">
    <h1>Adicionar jogo</h1>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do jogo" required>
        <input type="text" name="plataforma" placeholder="Plataforma" required>
        <textarea name="descricao" placeholder="Descrição"></textarea>

        <select name="categoria_id" required>
            <option value="">Selecione uma categoria</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria["id"] ?>">
                    <?= htmlspecialchars($categoria["nome"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Salvar jogo</button>
    </form>

    <a href="listar.php">Voltar ao catálogo</a>
</main>
</body>
</html>