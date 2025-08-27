<?php
session_start(); 

// Verifica se a sessão 'usuario' NÃO existe
if (!isset($_SESSION['usuario'])) {
    // Se não existir, destrói qualquer sessão iniciada por segurança
    session_destroy();
    // Redireciona o usuário para a página de login
    header("Location: login.php");
    // Garante que o script pare de ser executado aqui
    exit();
}
?>

<?php
// Inclui o arquivo de conexão com o banco de dados
include "conexao.php";

// Prepara a consulta SQL para buscar os nomes dos usuários.
// A consulta agora tem TRÊS condições:
// 1. O perfil deve ser '2' (aluno).
// 2. O status 'ativo' deve ser '1' (ou seja, o aluno está ativo).
// 3. Ordena os resultados por nome.
$sql = "SELECT nome FROM usuarios WHERE perfil = 2 AND ativo = 1 ORDER BY nome";

// Executa a consulta no banco de dados
$result = $conexao->query($sql);

// Cria um array vazio para armazenar os nomes dos alunos
$nomes = [];

// Verifica se a consulta retornou algum resultado
if ($result->num_rows > 0) {
    // Loop para percorrer cada linha de resultado
    while($row = $result->fetch_assoc()) {
        // Adiciona o nome do aluno ao array $nomes
        $nomes[] = $row['nome'];
    }
}

// Define o tipo de conteúdo da resposta como JSON, para o JavaScript entender
header('Content-Type: application/json');

// Converte o array de nomes para o formato JSON e o envia como resposta
echo json_encode($nomes);

// Fecha a conexão com o banco de dados
$conexao->close();
?>