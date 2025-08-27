<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Alunos</title>
    <link rel="stylesheet" href="./css/agendamento.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .tabela-gerenciamento {
            width: 80%; 
            margin: 20px auto; 
            border-collapse: collapse; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 2px solid #333; 
        }

        .tabela-gerenciamento th, .tabela-gerenciamento td {
            padding: 12px 15px; 
            border: 1px solid #333; 
            text-align: left;
        }
        .tabela-gerenciamento th { 
            background-color: #e9ecef; 
            color: #333;
            font-size: 1.1em;
            border-bottom: 2px solid #333; 
        }
        
        .tabela-gerenciamento tr:nth-child(even) { 
            background-color: #f9f9f9; 
        }
        .status-ativo { color: green; font-weight: bold; }
        .status-inativo { color: red; font-weight: bold; }
        .btn-acao {
            padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; color: white; font-size: 14px;
        }
        .btn-desativar { background-color: #f44336; }
        .btn-reativar { background-color: #4CAF50; }
        
        .cabecalho nav .btn-voltar {
            position: absolute;
            top: 30px;
            left: 40px;
            background-color: #a3c9f9;
            color: #1e1e1e;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease;
        }
        
        .cabecalho nav .btn-voltar:hover {
            background-color: #90b8ea;
            color: #1e1e1e;
        }
    </style>
</head>
<body>
    <header class="cabecalho">
        <h1 class="titulo">Gerenciar Alunos</h1>
        <nav>
             <a href="agendamento.php" class="btn-voltar">Voltar para Agenda</a>
        </nav>
    </header>

    <table class="tabela-gerenciamento">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Usuário</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php
                // Query para buscar TODOS os alunos (ativos e inativos)
                $sql = "SELECT id, nome, usuario, ativo FROM usuarios WHERE perfil = 2 ORDER BY nome";
                $result = $conexao->query($sql);

                if ($result->num_rows > 0) {
                    while($aluno = $result->fetch_assoc()) {
                        $status_class = $aluno['ativo'] ? 'status-ativo' : 'status-inativo';
                        $status_text = $aluno['ativo'] ? 'Ativo' : 'Inativo';
                        $botao_class = $aluno['ativo'] ? 'btn-desativar' : 'btn-reativar';
                        $botao_text = $aluno['ativo'] ? 'Desativar' : 'Reativar';
                        $acao = $aluno['ativo'] ? 'desativar' : 'reativar';

                        echo "
                        <tr id='aluno-{$aluno['id']}'>
                            <td>" . htmlspecialchars($aluno['nome']) . "</td>
                            <td>" . htmlspecialchars($aluno['usuario']) . "</td>
                            <td class='{$status_class}'>{$status_text}</td>
                            <td>
                                <button class='btn-acao {$botao_class}' data-id='{$aluno['id']}' data-acao='{$acao}'>
                                    {$botao_text}
                                </button>
                            </td>
                        </tr>
                        ";
                    }
                } else {
                    echo "<tr><td colspan='4'>Nenhum aluno encontrado.</td></tr>";
                }
            ?>
        </tbody>
    </table>

    <script src="./js/gerenciar_alunos.js"></script>

</body>
</html>