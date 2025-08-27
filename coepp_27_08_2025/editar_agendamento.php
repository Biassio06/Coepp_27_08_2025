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
$novo_paciente_nome = $_POST['novo_paciente_nome'] ?? null;
$nova_sala_id = $_POST['nova_sala_id'] ?? null;

if (!$aluno_nome || !$data || !$hora || !$novo_paciente_nome || !$nova_sala_id) {
    echo json_encode(['success' => false, 'message' => 'Todos os campos para edição são obrigatórios.']);
    exit;
}

$dataAgendamento = new DateTime($data);
$hoje = new DateTime('today');
if ($dataAgendamento < $hoje) {
    echo json_encode(['success' => false, 'message' => 'Não é possível editar para uma data no passado.']);
    exit;
}

// --- Busca de IDs ---
$stmt_aluno = $conexao->prepare("SELECT id FROM usuarios WHERE nome = ?");
$stmt_aluno->bind_param("s", $aluno_nome);
$stmt_aluno->execute();
$result_aluno = $stmt_aluno->get_result();
if ($result_aluno->num_rows === 0) { echo json_encode(['success' => false, 'message' => 'Aluno não encontrado.']); exit; }
$aluno = $result_aluno->fetch_assoc();
$aluno_id = $aluno['id'];
$stmt_aluno->close();

$stmt_paciente = $conexao->prepare("SELECT id FROM pacientes WHERE nome = ?");
$stmt_paciente->bind_param("s", $novo_paciente_nome);
$stmt_paciente->execute();
$result_paciente = $stmt_paciente->get_result();
if ($result_paciente->num_rows === 0) { echo json_encode(['success' => false, 'message' => 'Novo paciente não encontrado.']); exit; }
$paciente = $result_paciente->fetch_assoc();
$novo_paciente_id = $paciente['id'];
$stmt_paciente->close();

$stmt_sala = $conexao->prepare("SELECT nome FROM salas WHERE id = ?");
$stmt_sala->bind_param("i", $nova_sala_id);
$stmt_sala->execute();
$result_sala = $stmt_sala->get_result();
$sala = $result_sala->fetch_assoc();
$nova_sala_nome = $sala['nome'] ?? 'Desconhecida';
$stmt_sala->close();


// --- Execução do UPDATE ---
$sql = "UPDATE agendamentos SET id_paciente = ?, id_sala = ? WHERE id_usuario = ? AND data = ? AND hora = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("iiiss", $novo_paciente_id, $nova_sala_id, $aluno_id, $data, $hora);

try {
    $stmt->execute();
    echo json_encode([ 'success' => true, 'message' => '✅ Agendamento atualizado com sucesso!', 'novo_paciente_nome' => $novo_paciente_nome, 'nova_sala_nome' => $nova_sala_nome ]);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        $error_message = $e->getMessage();
        if (strpos($error_message, 'idx_sala_data_hora') !== false) {
            echo json_encode(['success' => false, 'message' => '❌ Erro: A nova sala já está ocupada neste horário.']);
        } elseif (strpos($error_message, 'idx_paciente_data_hora') !== false) {
            echo json_encode(['success' => false, 'message' => '❌ Erro: O novo paciente já tem uma consulta neste horário.']);
        } else {
            echo json_encode(['success' => false, 'message' => '❌ Erro de conflito ao atualizar agendamento.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

$stmt->close();
$conexao->close();
?>