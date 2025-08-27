<?php
require 'conexao.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    // Retorna um erro se o usuário não estiver logado
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit();
}

// CAST(SUBSTRING(nome, 6) AS UNSIGNED) extrai o número depois de "Sala " e o trata como um número, não como texto.
$sql = "SELECT id, nome FROM salas ORDER BY CAST(SUBSTRING(nome, 6) AS UNSIGNED)";
$result = $conexao->query($sql);

$salas = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $salas[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($salas);

$conexao->close();
?>