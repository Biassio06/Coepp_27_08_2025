<?php
session_start();
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
  

  <div class="container mt-4">
    <div class="row">
      <div class="login-container">
        <h2>Bem vindo(a)!</h2>
        <form name="login" action="processa.php" method="POST">
          <div class="form-group">
            <label for="username">Usuário:</label>
            <input type="text" class="input-field" id="username" placeholder="Digite seu usuário" name="username" required>
          </div>
          <div class="form-group">
            <label for="password">Senha:</label>
            <input type="password" class="input-field" id="password" placeholder="Digite sua senha" name="password" required>
          </div>
          <input type="submit" class="btn-login" name="login_usuario" value="Entrar">
        </form>
      </div>
    </div>
  </div>
</body>
</html>

