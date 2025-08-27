<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit();
}

header('Content-Type: application/json');

$nome_paciente = $_GET['paciente'] ?? null;

if (empty($nome_paciente)) {
    echo json_encode(['success' => false, 'message' => 'Nome do paciente não fornecido.']);
    exit;
}

// 1. Achar o ID do paciente a partir do nome
$stmt_paciente = $conexao->prepare("SELECT id FROM pacientes WHERE nome = ?");
$stmt_paciente->bind_param("s", $nome_paciente);
$stmt_paciente->execute();
$result_paciente = $stmt_paciente->get_result();

if ($result_paciente->num_rows === 0) {
    echo json_encode(['success' => true, 'historico' => []]); // Paciente sem histórico
    exit;
}
$paciente = $result_paciente->fetch_assoc();
$paciente_id = $paciente['id'];
$stmt_paciente->close();


// 2. Buscar todos os agendamentos desse paciente, juntando com o nome do aluno e da sala
$sql = "SELECT 
            a.data, 
            a.hora,
            u.nome AS aluno_nome,
            s.nome AS sala_nome
        FROM agendamentos a
        JOIN usuarios u ON a.id_usuario = u.id
        JOIN salas s ON a.id_sala = s.id
        WHERE a.id_paciente = ?
        ORDER BY a.data DESC, a.hora DESC"; // Ordena do mais recente para o mais antigo

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $paciente_id);
$stmt->execute();
$resultado = $stmt->get_result();

$historico = [];
if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        $historico[] = $linha;
    }
}

$stmt->close();
$conexao->close();

echo json_encode(['success' => true, 'historico' => $historico]);
?>