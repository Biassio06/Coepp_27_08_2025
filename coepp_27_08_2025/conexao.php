<?php
// Arquivo: conexao.php (VERSÃO CORRIGIDA)

$host = "ec2-3-131-141-8.us-east-2.compute.amazonaws.com";
$usuario = "root";
$senha = "Senha@123";
$banco = "sistema_saude";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    // Define o cabeçalho para indicar que a resposta é JSON
    header('Content-Type: application/json');
    // Envia uma resposta de erro em formato JSON
    echo json_encode([
        'success' => false,
        'message' => 'Falha na conexão com o banco de dados: ' . $conexao->connect_error
    ]);
    // Para a execução do script
    exit();
}

// Define o charset para UTF-8 para evitar problemas com acentos
$conexao->set_charset("utf8");

?>