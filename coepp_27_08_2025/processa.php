<?php
session_start();
require 'conexao.php';

// LÓGICA DE CADASTRO DE USUÁRIO (ALUNO/DOCENTE) ATUALIZADA
if (isset($_POST['cadastrar_usuario'])) {
    // Dados comuns a todos os usuários
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $cpf = mysqli_real_escape_string($conexao, trim($_POST['cpf']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $perfil = (int)trim($_POST['tipo_usuario']);
    $data_nascimento = !empty($_POST['data_nascimento']) ? mysqli_real_escape_string($conexao, trim($_POST['data_nascimento'])) : null;
    $telefone = mysqli_real_escape_string($conexao, trim($_POST['telefone']));
    $observacoes = mysqli_real_escape_string($conexao, trim($_POST['observacoes']));

    // SE FOR ALUNO (perfil = 2)
    if ($perfil === 2) {
        // O 'usuario' é o próprio nome completo. A senha fica NULL.
        $usuario = $nome; 
        
        $sql = "INSERT INTO usuarios (usuario, nome, cpf, email, perfil, senha, data_nascimento, telefone, observacoes) VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ssssisss", $usuario, $nome, $cpf, $email, $perfil, $data_nascimento, $telefone, $observacoes);
    } 
    // SE FOR DOCENTE ou outro perfil que precise de login
    else {
        $usuario = mysqli_real_escape_string($conexao, trim($_POST['usuario']));
        $senha = trim($_POST['senha']);
        $confirmar_senha = trim($_POST['confirmar_senha']);

        if (empty($usuario) || empty($senha)) {
            $_SESSION['mensagem'] = ['texto' => "Usuário e senha são obrigatórios para este perfil!", 'tipo' => 'erro'];
            header("Location: cadastro.php?tipo=$perfil");
            exit();
        }
        if ($senha !== $confirmar_senha) {
            $_SESSION['mensagem'] = ['texto' => "As senhas não coincidem!", 'tipo' => 'erro'];
            header("Location: cadastro.php?tipo=$perfil");
            exit();
        }
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (usuario, nome, cpf, email, perfil, senha, data_nascimento, telefone, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ssssissss", $usuario, $nome, $cpf, $email, $perfil, $senha_hash, $data_nascimento, $telefone, $observacoes);
    }

    // Executa e trata a resposta
    if ($stmt->execute()) {
        $_SESSION['mensagem'] = ['texto' => 'Usuário criado com sucesso!', 'tipo' => 'sucesso'];
    } else {
        if ($conexao->errno == 1062) {
             $_SESSION['mensagem'] = ['texto' => 'Erro: Usuário ou CPF já cadastrado.', 'tipo' => 'erro'];
        } else {
             $_SESSION['mensagem'] = ['texto' => 'Erro ao criar usuário: ' . $stmt->error, 'tipo' => 'erro'];
        }
    }
    $stmt->close();
    header("Location: cadastro.php?tipo=$perfil");
    exit;
}


// LÓGICA DE CADASTRO DE PACIENTE ATUALIZADA
if (isset($_POST['cadastrar_paciente'])) {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $cpf = mysqli_real_escape_string($conexao, trim($_POST['cpf']));
    $data_nascimento = !empty($_POST['data_nascimento']) ? mysqli_real_escape_string($conexao, trim($_POST['data_nascimento'])) : null;
    $telefone = mysqli_real_escape_string($conexao, trim($_POST['telefone']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $observacoes = mysqli_real_escape_string($conexao, trim($_POST['observacoes']));

    if (empty($nome) || empty($cpf)) {
        $_SESSION['mensagem'] = ['texto' => 'Nome e CPF do paciente são obrigatórios.', 'tipo' => 'erro'];
        header("Location: cadastro.php?tipo=4");
        exit();
    }

    $sql = "INSERT INTO pacientes (nome, cpf, data_nascimento, telefone, email, observacoes) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    if ($stmt === false) {
        $_SESSION['mensagem'] = ['texto' => 'Erro ao preparar a query: ' . $conexao->error, 'tipo' => 'erro'];
        header("Location: cadastro.php?tipo=4");
        exit();
    }
    $stmt->bind_param("ssssss", $nome, $cpf, $data_nascimento, $telefone, $email, $observacoes);
    if ($stmt->execute()) {
        $_SESSION['mensagem'] = ['texto' => 'Paciente cadastrado com sucesso!', 'tipo' => 'sucesso'];
    } else {
        if ($conexao->errno == 1062) {
            $_SESSION['mensagem'] = ['texto' => 'Erro: Paciente com este CPF já está cadastrado.', 'tipo' => 'erro'];
        } else {
            $_SESSION['mensagem'] = ['texto' => 'Erro ao cadastrar paciente: ' . $stmt->error, 'tipo' => 'erro'];
        }
    }
    $stmt->close();
    header("Location: cadastro.php?tipo=4");
    exit();
}


// LÓGICA DE LOGIN DE USUÁRIO (EXISTENTE)
if (isset($_POST['login_usuario'])) {
    $usuario = mysqli_real_escape_string($conexao, trim($_POST['username']));
    $senha = trim($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE usuario = ? LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $usuarioDB = $resultado->fetch_assoc();
        
        if (!empty($usuarioDB['senha']) && password_verify($senha, $usuarioDB['senha'])) {
            $_SESSION['usuario'] = $usuarioDB['usuario'];
            $_SESSION['nome'] = $usuarioDB['nome'];
            header('Location: agendamento.php');
            exit;
        } else {
            $_SESSION['mensagem'] = 'Usuário ou senha incorreta.';
            header('Location: login.php');
            exit;
        }
    } else {
        $_SESSION['mensagem'] = 'Usuário ou senha incorreta.';
        header('Location: login.php');
        exit;
    }
}


// BLOCOS ANTIGOS (mantidos por segurança)
if (isset($_POST['update_usuario'])) {
	$usuario_id = mysqli_real_escape_string($conexao, $_POST['usuario_id']);
	$nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
	$email = mysqli_real_escape_string($conexao, trim($_POST['email']));
	$data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
	$senha = trim($_POST['senha']);
	$sql = "UPDATE usuarios SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento'";
	if (!empty($senha)) {
		$sql .= ", senha='" . password_hash($senha, PASSWORD_DEFAULT) . "'";
	}
	$sql .= " WHERE id = '$usuario_id'";
	mysqli_query($conexao, $sql);
	if (mysqli_affected_rows($conexao) > 0) {
		$_SESSION['mensagem'] = 'Usuário atualizado com sucesso';
		header('Location: index.php');
		exit;
	} else {
		$_SESSION['mensagem'] = 'Usuário não foi atualizado';
		header('Location: index.php');
		exit;
	}
}
if (isset($_POST['delete_usuario'])) {
	$usuario_id = mysqli_real_escape_string($conexao, $_POST['delete_usuario']);
	$sql = "DELETE FROM usuarios WHERE id = '$usuario_id'";
	mysqli_query($conexao, $sql);
	if (mysqli_affected_rows($conexao) > 0) {
		$_SESSION['message'] = 'Usuário deletado com sucesso';
		header('Location: index.php');
		exit;
	} else {
		$_SESSION['message'] = 'Usuário não foi deletado';
		header('Location: index.php');
		exit;
	}
}

?>