<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit();
}

header('Content-Type: application/json');

$aluno_nome = $_POST['aluno_nome'] ?? null;
$data = $_POST['data'] ?? null;
$hora = $_POST['hora'] ?? null;
$novo_status = $_POST['novo_status'] ?? null;

// Lista de status permitidos simplificada
$status_permitidos = ['Agendado', 'Realizado', 'Cancelado', 'Falta'];
if (!$aluno_nome || !$data || !$hora || !in_array($novo_status, $status_permitidos)) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos para atualizar o status.']);
    exit;
}

// 1. Achar o ID do aluno
$stmt_aluno = $conexao->prepare("SELECT id FROM usuarios WHERE nome = ?");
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

// 2. Executa o comando UPDATE
$sql = "UPDATE agendamentos SET status = ? WHERE id_usuario = ? AND data = ? AND hora = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("siss", $novo_status, $aluno_id, $data, $hora);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Status atualizado com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Nenhum agendamento encontrado para atualizar ou o status já era o mesmo.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar o status no banco de dados.']);
}

$stmt->close();
$conexao->close();
?>