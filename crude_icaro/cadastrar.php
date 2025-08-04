<?php
// cadastro.php - Versão corrigida com validação e segurança
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);

    // Validação simples dos campos
    if (empty($nome) || empty($email)) {
        echo "Por favor, preencha todos os campos.";
    } else {
        // Usando prepared statement para evitar SQL Injection
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $nome, $email);
            $executado = $stmt->execute();

            if ($executado) {
                // Redireciona para index.php após cadastro com sucesso
                header("Location: index.php");
                exit;
            } else {
                echo "Erro ao cadastrar o usuário.";
            }

            $stmt->close();
        } else {
            echo "Erro na preparação da consulta.";
        }
    }
}
?>

<!-- Formulário HTML -->
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    <input type="submit" value="Cadastrar">
</form>
