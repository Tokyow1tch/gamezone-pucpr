<?php
require_once "../includes/protecao.php";
require_once "../conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM jogos WHERE id = ?");
$stmt->execute([$id]);
$jogo = $stmt->fetch();

if (!$jogo) {
    header("Location: listar.php");
    exit;
}

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $plataforma = trim($_POST["plataforma"]);
    $descricao = trim($_POST["descricao"]);
    $categoria = $_POST["categoria_id"];

    if ($nome && $plataforma && $categoria) {
        $sql = "UPDATE jogos
                SET nome = ?, plataforma = ?, descricao = ?, categoria_id = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $plataforma, $descricao, $categoria, $id]);

        header("Location: listar.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar jogo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="container">
    <h1>Editar jogo</h1>

    <form method="POST">
        <input type="text" name="nome"
               value="<?= htmlspecialchars($jogo["nome"]) ?>" required>

        <input type="text" name="plataforma"
               value="<?= htmlspecialchars($jogo["plataforma"]) ?>" required>

        <textarea name="descricao"><?= htmlspecialchars($jogo["descricao"]) ?></textarea>

        <select name="categoria_id" required>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria["id"] ?>"
                    <?= $categoria["id"] == $jogo["categoria_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($categoria["nome"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Salvar alterações</button>
    </form>

    <a href="listar.php">Cancelar</a>
</main>
</body>
</html>