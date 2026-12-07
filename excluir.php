<?php
require_once "../includes/protecao.php";
require_once "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM jogos WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: listar.php");
exit;