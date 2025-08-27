<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit();
}

header('Content-Type: application/json');

if (empty($_POST['aluno_nome']) || empty($_POST['paciente_nome']) || empty($_POST['data']) || empty($_POST['hora']) || empty($_POST['sala_id'])) {
    echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios.']);
    exit;
}

$aluno_nome = $_POST['aluno_nome'];
$paciente_nome = $_POST['paciente_nome'];
$data = $_POST['data'];
$hora = $_POST['hora'];
$sala_id = $_POST['sala_id'];

// Pega a data enviada e a data de hoje no servidor
$dataAgendamento = new DateTime($data);
$hoje = new DateTime('today');

// Compara as datas
if ($dataAgendamento < $hoje) {
    echo json_encode(['success' => false, 'message' => 'Não é possível agendar para uma data no passado.']);
    exit;
}

// --- Busca de IDs ---
$stmt_aluno = $conexao->prepare("SELECT id FROM usuarios WHERE nome = ? AND perfil = 2");
$stmt_aluno->bind_param("s", $aluno_nome);
$stmt_aluno->execute();
$result_aluno = $stmt_aluno->get_result();
if ($result_aluno->num_rows === 0) { echo json_encode(['success' => false, 'message' => 'Aluno não encontrado.']); exit; }
$aluno = $result_aluno->fetch_assoc();
$aluno_id = $aluno['id'];
$stmt_aluno->close();

$stmt_paciente = $conexao->prepare("SELECT id FROM pacientes WHERE nome = ?");
$stmt_paciente->bind_param("s", $paciente_nome);
$stmt_paciente->execute();
$result_paciente = $stmt_paciente->get_result();
if ($result_paciente->num_rows === 0) { echo json_encode(['success' => false, 'message' => 'Paciente não encontrado. Cadastre-o primeiro.']); exit; }
$paciente = $result_paciente->fetch_assoc();
$paciente_id = $paciente['id'];
$stmt_paciente->close();

$stmt_sala = $conexao->prepare("SELECT nome FROM salas WHERE id = ?");
$stmt_sala->bind_param("i", $sala_id);
$stmt_sala->execute();
$result_sala = $stmt_sala->get_result();
$sala = $result_sala->fetch_assoc();
$sala_nome = $sala['nome'] ?? 'Desconhecida';
$stmt_sala->close();


// --- Inserção com tratamento de exceção ---
$sql = "INSERT INTO agendamentos (id_usuario, id_paciente, id_sala, data, hora) VALUES (?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Erro CRÍTICO ao preparar a query: ' . $conexao->error]);
    exit;
}
$stmt->bind_param("iiiss", $aluno_id, $paciente_id, $sala_id, $data, $hora);

try {
    $stmt->execute();
    echo json_encode([ 'success' => true, 'message' => '✅ Agendamento salvo com sucesso!', 'sala_nome' => $sala_nome ]);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { 
        $error_message = $e->getMessage();
        if (strpos($error_message, 'unico_agendamento') !== false) {
            echo json_encode(['success' => false, 'message' => '❌ Este aluno já possui um agendamento neste horário.']);
        } elseif (strpos($error_message, 'idx_sala_data_hora') !== false) {
            echo json_encode(['success' => false, 'message' => '❌ Esta sala já está ocupada neste horário.']);
        } elseif (strpos($error_message, 'idx_paciente_data_hora') !== false) {
            echo json_encode(['success' => false, 'message' => '❌ Este paciente já possui um agendamento neste mesmo horário.']);
        } else {
            echo json_encode(['success' => false, 'message' => '❌ Horário indisponível. Conflito de agendamento.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
}

$stmt->close();
$conexao->close();
?>