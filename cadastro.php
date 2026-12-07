
<?php
require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem = "Preencha todos os campos!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Digite um e-mail válido!";
    } elseif (strlen($senha) < 6) {
        $mensagem = "A senha precisa ter pelo menos 6 caracteres!";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO usuarios (nome, email, senha)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $email, $senhaHash]);

            header("Location: login.php");
            exit;

        } catch (PDOException $e) {
            $mensagem = "Este e-mail já está cadastrado!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - GameZone</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>GAMEZONE</h1>
    <p>Faça parte do nosso universo gamer!</p>
</header>

<main class="container">

    <h2>Criar conta</h2>

    <p>Cadastre-se para acessar nosso catálogo de jogos.</p>

    <?php if (!empty($mensagem)): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="nome"
            placeholder="Seu nome completo"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Seu e-mail"
            required
        >

        <input
            type="password"
            name="senha"
            placeholder="Crie uma senha (mínimo 6 caracteres)"
            minlength="6"
            required
        >

        <button type="submit">Criar minha conta</button>

    </form>

    <p>Já possui uma conta?</p>

    <a href="login.php">Fazer login</a>

    <br><br>

    <a href="index.php">Voltar ao início</a>

</main>

</body>
</html>
