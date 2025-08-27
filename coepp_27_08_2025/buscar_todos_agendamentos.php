<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    http_response_code(403);
    exit();
}
header('Content-Type: application/json');

$start_date = $_GET['start'];
$end_date = $_GET['end'];

if (empty($start_date) || empty($end_date)) {
    echo json_encode([]);
    exit;
}

// A consulta agora seleciona ambos os nomes explicitamente
$sql = "SELECT 
            a.id,
            p.nome AS paciente_nome, -- Nome do Paciente
            u.nome AS aluno_nome,    -- Nome do Aluno
            CONCAT(a.data, 'T', a.hora) AS start,
            a.id_usuario AS resourceId,
            s.nome AS sala,
            a.status
        FROM agendamentos a
        JOIN usuarios u ON a.id_usuario = u.id
        JOIN pacientes p ON a.id_paciente = p.id
        JOIN salas s ON a.id_sala = s.id
        WHERE a.data BETWEEN ? AND ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$resultado = $stmt->get_result();

$eventos = [];
if ($resultado) {
    while ($linha = $resultado->fetch_assoc()) {
        $eventos[] = [
            'id' => $linha['id'],
            'resourceId' => $linha['resourceId'],
            'title' => $linha['paciente_nome'], // O título principal continua sendo o paciente
            'start' => $linha['start'],
            'extendedProps' => [ // Colocamos os dados extras aqui
                'aluno' => $linha['aluno_nome'],
                'sala' => $linha['sala'],
                'status' => $linha['status']
            ]
        ];
    }
}

echo json_encode($eventos);
$stmt->close();
$conexao->close();
?>