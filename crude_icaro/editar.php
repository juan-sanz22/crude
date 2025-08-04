<?php
include("conexao.php");

// Valida o ID para garantir que seja um número inteiro
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    // Se o ID for inválido, redireciona para a página principal ou exibe erro
    header("Location: index.php");
    exit;
}

// Busca os dados do usuário pelo ID usando prepared statement
$stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Nenhum registro encontrado, redireciona
    $stmt->close();
    header("Location: index.php");
    exit;
}

$dado = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);

    // Validação básica dos campos
    if (empty($nome) || empty($email)) {
        echo "Por favor, preencha todos os campos.";
    } else {
        // Atualiza os dados com prepared statement
        $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nome, $email, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        } else {
            echo "Erro ao atualizar os dados.";
        }
    }
}
?>

<form method="POST">
    Nome: <input type="text" name="nome" value="<?= htmlspecialchars($dado['nome']) ?>" required><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($dado['email']) ?>" required><br>
    <input type="submit" value="Salvar">
</form>