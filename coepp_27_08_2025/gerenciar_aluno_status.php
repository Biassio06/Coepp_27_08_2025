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
require 'conexao.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
    exit;
}

// Pega o ID do aluno e a ação a ser feita (desativar/reativar)
$id_usuario = $_POST['id_usuario'] ?? null;
$acao = $_POST['acao'] ?? null;

if (empty($id_usuario) || empty($acao)) {
    echo json_encode(['success' => false, 'message' => 'Dados insuficientes.']);
    exit;
}

// Define o novo status com base na ação
// Se a ação for 'desativar', o novo status é 0. Caso contrário (reativar), é 1.
$novo_status = ($acao === 'desativar') ? 0 : 1;

// Prepara a query para ATUALIZAR o status do usuário
$sql = "UPDATE usuarios SET ativo = ? WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $novo_status, $id_usuario);

if ($stmt->execute()) {
    $message = ($novo_status === 0) ? 'Aluno desativado com sucesso!' : 'Aluno reativado com sucesso!';
    echo json_encode(['success' => true, 'message' => $message]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar o status do aluno.']);
}

$stmt->close();
$conexao->close();
?>