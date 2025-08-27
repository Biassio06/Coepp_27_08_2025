<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios Gerenciais</title>
    <link rel="stylesheet" href="./css/agendamento.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .container-relatorio {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .filtros {
            display: flex;
            gap: 20px;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .filtros label {
            font-weight: bold;
        }
        .filtros input[type="date"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .filtros button {
            background-color: #a3c9f9;
            color: #1a1a1a;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .filtros button:hover {
            background-color: #90b8ea;
        }
        #resultado-relatorio table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        #resultado-relatorio th, #resultado-relatorio td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        #resultado-relatorio th {
            background-color: #f4f4f4;
        }
        #resultado-relatorio tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <header class="cabecalho">
        <h1 class="titulo">Relatórios Gerenciais</h1>
        <nav>
             <a href="agendamento.php" class="btn-voltar" style="position: absolute; top: 30px; left: 40px; background-color: #a3c9f9; color: #1e1e1e; padding: 10px 16px; border-radius: 8px; font-weight: bold; text-decoration: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">Voltar para Agenda</a>
        </nav>
    </header>

    <div class="container-relatorio">
        <h3>Atendimentos por Aluno</h3>
        <div class="filtros">
            <label for="data-inicio">De:</label>
            <input type="date" id="data-inicio">

            <label for="data-fim">Até:</label>
            <input type="date" id="data-fim">

            <button id="btn-gerar-relatorio">Gerar Relatório</button>
        </div>

        <div id="resultado-relatorio">
            </div>
    </div>
    
    <script src="./js/relatorios.js"></script>
</body>
</html>