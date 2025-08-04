<?php
include("conexao.php");

// Valida o ID recebido pela URL para garantir que seja um número inteiro
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    // Se o ID for inválido, redireciona para a página principal
    header("Location: index.php");
    exit;
}

// Prepara a consulta para exclusão com segurança
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    // Redireciona para index após exclusão
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao tentar excluir o usuário.";
}
