<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit();
}

header('Content-Type: application/json');

$data_inicio = $_GET['inicio'] ?? null;
$data_fim = $_GET['fim'] ?? null;

if (empty($data_inicio) || empty($data_fim)) {
    echo json_encode(['success' => false, 'message' => 'Período de datas não fornecido.']);
    exit;
}

// A consulta SQL que conta e agrupa os atendimentos
$sql = "SELECT 
            u.nome, 
            COUNT(a.id) as total_atendimentos
        FROM agendamentos a
        JOIN usuarios u ON a.id_usuario = u.id
        WHERE 
            a.data BETWEEN ? AND ?  -- Filtra pelo período de tempo selecionado
            AND u.perfil = 2          -- Garante que estamos contando apenas alunos
        GROUP BY 
            u.id, u.nome              -- Agrupa os resultados por aluno para a contagem
        ORDER BY 
            total_atendimentos DESC;  -- Ordena do que mais atendeu para o que menos atendeu";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ss", $data_inicio, $data_fim);

try {
    $stmt->execute();
    $resultado = $stmt->get_result();
    $dados_relatorio = [];
    while ($linha = $resultado->fetch_assoc()) {
        $dados_relatorio[] = $linha;
    }
    echo json_encode(['success' => true, 'dados' => $dados_relatorio]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao gerar o relatório: ' . $e->getMessage()]);
}

$stmt->close();
$conexao->close();

?>