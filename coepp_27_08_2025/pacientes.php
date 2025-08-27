<?php
session_start(); 

// Verifica se a sessão 'usuario' NÃO existe
if (!isset($_SESSION['usuario'])) {
    // Se não existir, destrói qualquer sessão iniciada por segurança
    session_destroy();
    // Redireciona o usuário para a página de login
    header("Location: login.php");
    // Garante que o script pare de ser executado aqui
    exit();
}
?>

<?php
include "conexao.php";

$sql = "SELECT nome FROM pacientes ORDER BY nome";
$result = $conexao->query($sql);

$nomes = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $nomes[] = $row['nome'];
    }
}

header('Content-Type: application/json');
echo json_encode($nomes);
?>
