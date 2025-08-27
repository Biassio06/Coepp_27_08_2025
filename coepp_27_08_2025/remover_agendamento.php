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
// Arquivo: remover_agendamento.php

require 'conexao.php';

header('Content-Type: application/json');

// O JavaScript enviará os dados via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método de requisição inválido.']);
    exit;
}

// Validação básica dos dados recebidos
if (empty($_POST['aluno_nome']) || empty($_POST['data']) || empty($_POST['hora'])) {
    echo json_encode(['success' => false, 'message' => 'Dados insuficientes para remover o agendamento.']);
    exit;
}

$aluno_nome = $_POST['aluno_nome'];
$data = $_POST['data'];
$hora = $_POST['hora'];

// 1. Precisamos do ID do aluno para garantir que estamos apagando o agendamento certo.
$stmt_aluno = $conexao->prepare("SELECT id FROM usuarios WHERE nome = ? AND perfil = 2");
$stmt_aluno->bind_param("s", $aluno_nome);
$stmt_aluno->execute();
$result_aluno = $stmt_aluno->get_result();
if ($result_aluno->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Aluno não encontrado.']);
    exit;
}
$aluno = $result_aluno->fetch_assoc();
$aluno_id = $aluno['id'];
$stmt_aluno->close();


// 2. Executar o comando DELETE no banco de dados
//    Usamos id_usuario, data e hora para identificar unicamente o agendamento a ser removido.
$sql = "DELETE FROM agendamentos WHERE id_usuario = ? AND data = ? AND hora = ?";
$stmt = $conexao->prepare($sql);

if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Erro ao preparar a query de remoção: ' . $conexao->error]);
    exit;
}

$stmt->bind_param("iss", $aluno_id, $data, $hora);

if ($stmt->execute()) {
    // a função affected_rows diz se alguma linha foi realmente deletada.
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Agendamento removido com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Nenhum agendamento correspondente foi encontrado para remover.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao remover agendamento: ' . $stmt->error]);
}

$stmt->close();
$conexao->close();
?>