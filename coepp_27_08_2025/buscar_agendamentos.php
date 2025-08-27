<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode([]);
    exit;
}

header('Content-Type: application/json');

$aluno_nome = $_GET['aluno_nome'] ?? null;
$data = $_GET['data'] ?? null;

if (empty($aluno_nome) || empty($data)) {
    echo json_encode([]);
    exit;
}

// 1. Buscar ID do aluno (sem alterações)
$stmt_aluno = $conexao->prepare("SELECT id FROM usuarios WHERE nome = ? AND perfil = 2");
$stmt_aluno->bind_param("s", $aluno_nome);
$stmt_aluno->execute();
$result_aluno = $stmt_aluno->get_result();
if ($result_aluno->num_rows === 0) {
    echo json_encode([]);
    exit;
}
$aluno = $result_aluno->fetch_assoc();
$aluno_id = $aluno['id'];
$stmt_aluno->close();

// 2. Buscar os agendamentos, agora incluindo o status
$sql = "SELECT 
            a.hora, 
            p.nome AS paciente_nome, 
            s.nome AS sala_nome,
            a.status 
        FROM agendamentos AS a
        JOIN pacientes AS p ON a.id_paciente = p.id
        JOIN salas AS s ON a.id_sala = s.id
        WHERE a.id_usuario = ? AND a.data = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("is", $aluno_id, $data);
$stmt->execute();
$resultado = $stmt->get_result();

$agendamentos_do_dia = [];
if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        $hora_formatada = substr($linha['hora'], 0, 5); 
        $agendamentos_do_dia[$hora_formatada] = [
            'paciente' => $linha['paciente_nome'],
            'sala' => $linha['sala_nome'],
            'status' => $linha['status'] 
        ];
    }
}

$stmt->close();
$conexao->close();

echo json_encode($agendamentos_do_dia);
?>