<?php
include("conexao.php");

// Consulta corrigida: "FROM" ao invés de "FORM"
$sql = "SELECT * FROM usuarios ORDER BY nome ASC";
$resultado = mysqli_query($conn, $sql);

echo "<h1>Lista de Usuários</h1>";

if ($resultado && mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>Nome</th><th>Email</th><th>Ações</th></tr>";

    while ($linha = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($linha['email']) . "</td>";
        echo "<td>
                <a href='editar.php?id=" . intval($linha['id']) . "'>Editar</a> | 
                <a href='excluir.php?id=" . intval($linha['id']) . "' onclick=\"return confirm('Tem certeza que deseja excluir este usuário?');\">Excluir</a>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>Nenhum usuário encontrado.</p>";
}
?>

<br>
<a href='cadastrar.php'>Cadastrar novo</a>
