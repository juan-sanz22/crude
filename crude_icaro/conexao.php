<?php
// conexao.php - Conexão com o banco corrigida

$host = "localhost";
$user = "root";
$password = "";
$db = "crud_exemplo";

// Corrigido: variável correta é $host, não $hot
$conn = mysqli_connect($host, $user, $password, $db);

// Verifica se houve erro na conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}
?>
