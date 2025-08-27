<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
require_once 'conexao.php';

// Configurações de título e tipo de usuário
$configuracoes = [
    '2' => ['titulo' => 'Cadastro de Aluno', 'db_id' => 2],
    '3' => ['titulo' => 'Cadastro de Docente', 'db_id' => 3],
    '4' => ['titulo' => 'Cadastro de Paciente', 'db_id' => 4]
];

$tipo_get = isset($_GET['tipo']) ? (int)$_GET['tipo'] : 0;

if (!array_key_exists($tipo_get, $configuracoes)) {
    die("<h1>Tipo de cadastro inválido.</h1>");
}

$titulo_pagina = $configuracoes[$tipo_get]['titulo'];
$tipo_usuario_id_form = $configuracoes[$tipo_get]['db_id'];
$eh_paciente = ($tipo_usuario_id_form === 4);
$eh_aluno = ($tipo_usuario_id_form === 2);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>
    <link rel="stylesheet" href="./css/cadastro.css" />
    <link rel="stylesheet" href="./css/agendamento.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        .btn-voltar {
            position: absolute; top: 30px; left: 40px; background-color: #a3c9f9; color: #1e1e1e;
            padding: 10px 16px; border-radius: 8px; font-weight: bold; text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: background-color 0.3s ease;
        }
        .btn-voltar:hover { background-color: #90b8ea; color: #1e1e1e; }
        .mensagem { padding: 15px; margin-bottom: 20px; border-radius: 5px; color: #fff; text-align: center; }
        .sucesso { background-color: #28a745; }
        .erro { background-color: #dc3545; }
    </style>
</head>
<body>
    <header class="cabecalho">
        <h1 class="titulo"><?php echo htmlspecialchars($titulo_pagina); ?></h1>
        <nav>
             <a href="agendamento.php" class="btn-voltar">Voltar para Agenda</a>
        </nav>
    </header>

    <div class="container">
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="mensagem <?php echo $_SESSION['mensagem']['tipo']; ?>">
                <?php echo $_SESSION['mensagem']['texto']; unset($_SESSION['mensagem']); ?>
            </div>
        <?php endif; ?>

        <form id="form-cadastro" method="POST" action="processa.php">
            <?php if ($eh_paciente): ?>
                <input type="hidden" name="cadastrar_paciente" value="1">
            <?php else: // Para Alunos e Docentes ?>
                <input type="hidden" name="cadastrar_usuario" value="1">
                <input type="hidden" name="tipo_usuario" value="<?php echo $tipo_usuario_id_form; ?>">
            <?php endif; ?>

            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required />
            
            <?php if ($eh_paciente): ?>
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required />
            <?php elseif (!$eh_paciente): // CPF obrigatório para Alunos e Docentes ?>
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required />
            <?php endif; ?>

            <?php if ($eh_aluno): // Aluno não tem usuário nem senha ?>
                <?php elseif (!$eh_paciente): // Docentes (e outros) têm usuário e senha ?>
                <label for="usuario">Usuário (para login):</label>
                <input type="text" id="usuario" name="usuario" required />
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required />
                <label for="confirmar_senha">Confirmar Senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" required />
            <?php endif; ?>

            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" />

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="telefone" placeholder="(99) 99999-9999" />

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" />

            <label for="observacoes">Observações:</label>
            <textarea id="observacoes" name="observacoes" rows="4"></textarea>

            <div class="form-buttons">
                <button type="submit" class="btn-cadastrar">Cadastrar</button>
                <button type="button" class="btn-cancelar" onclick="window.location.href='agendamento.php'">Cancelar</button>
            </div>
        </form>
    </div>
</body>
</html>