<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    http_response_code(403);
    exit();
}
header('Content-Type: application/json');

// Busca todos os alunos ativos para listá-los como "recursos" no calendário
$sql = "SELECT id, nome FROM usuarios WHERE perfil = 2 AND ativo = 1 ORDER BY nome";
$result = $conexao->query($sql);

$recursos = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $recursos[] = [
            'id'    => $row['id'], // O ID do recurso
            'title' => $row['nome']  // O nome que aparecerá na linha do recurso
        ];
    }
}

echo json_encode($recursos);
$conexao->close();
?>