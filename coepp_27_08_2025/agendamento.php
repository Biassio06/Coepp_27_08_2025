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
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Agenda dos Alunos</title>
    <link rel="stylesheet" href="./css/agendamento.css" />
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

    <header class="cabecalho">
        <h1 class="titulo">Agenda dos Alunos</h1>
        <nav>
            <ul>
                <li class="dropdown">
                    Menu
                    <div class="dropdown_menu">
                        <a href="calendario_geral.php"><button>Calendário Geral</button></a>
                        <a href="gerenciar_alunos.php"><button>Gerenciar Alunos</button></a>
                        <a href="cadastro.php?tipo=4"><button>Cadastro de Pacientes</button></a>
                        <a href="cadastro.php?tipo=2"><button>Cadastro de Alunos</button></a>
                        <a href="cadastro.php?tipo=3"><button>Cadastro de Docentes</button></a>
                        <a href="relatorios.php"><button>Relatórios</button></a>
                        <button class="botao-sair" onclick="window.location.href='logout.php'">Sair</button>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <?php
    include "conexao.php";

    // Puxar apenas usuários com ID 2 (esta query não é mais usada pelo agendamento.js, mas pode ser mantida ou removida)
    $sql = "SELECT id, nome FROM usuarios WHERE perfil = 2 ORDER BY nome";
    $result = $conexao->query($sql);
    ?>

    <script src="./js/agendamento.js" defer></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.querySelector(".dropdown");
            const menu = document.querySelector(".dropdown_menu");

            dropdown.addEventListener("click", function (event) {
                event.stopPropagation();
                menu.style.display = (menu.style.display === "block") ? "none" : "block";
            });

            document.addEventListener("click", function () {
                menu.style.display = "none";
            });
        });
    </script>

</body>
</html>