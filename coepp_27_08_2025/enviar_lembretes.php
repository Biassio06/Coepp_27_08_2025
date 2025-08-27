<?php
// Inclui os arquivos do PHPMailer e a conexão com o banco
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'conexao.php';

echo "Iniciando script de lembretes...\n";

// --- 1. Buscar os agendamentos de amanhã ---

// Pega a data de amanhã no formato do banco (AAAA-MM-DD)
$data_amanha = date('Y-m-d', strtotime('+1 day'));

$sql = "SELECT 
            p.nome AS paciente_nome,
            p.email AS paciente_email,
            u.nome AS aluno_nome,
            a.data,
            a.hora
        FROM agendamentos a
        JOIN pacientes p ON a.id_paciente = p.id
        JOIN usuarios u ON a.id_usuario = u.id
        WHERE a.data = ? AND a.status = 'Agendado'"; // Só envia para agendamentos ativos

$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $data_amanha);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Nenhum agendamento encontrado para amanhã ({$data_amanha}). Script finalizado.\n";
    exit;
}

// --- 2. Configurar o "Carteiro" (PHPMailer) ---

$mail = new PHPMailer(true);

try {
    //Configurações do servidor de e-mail (usando Gmail como exemplo)
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'teste.coepp@gmail.com'; // SEU EMAIL GMAIL
    $mail->Password   = 'zhgv qcqo pwmm mtnz';    // SUA SENHA DE APP DO GMAIL
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    //De quem é o e-mail
    $mail->setFrom('teste.coepp@gmail.com', 'Clínica COEPP FSA');

    // --- 3. Enviar um e-mail para cada agendamento ---
    
    while ($agendamento = $resultado->fetch_assoc()) {
        
        $paciente_email = $agendamento['paciente_email'];
        $paciente_nome = $agendamento['paciente_nome'];
        
        // Verifica se o paciente tem um e-mail cadastrado
        if (!empty($paciente_email)) {
            $mail->clearAddresses(); // Limpa o destinatário anterior
            $mail->addAddress($paciente_email, $paciente_nome);

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Lembrete de Consulta na Clínica COEPP FSA';
            
            $hora_formatada = date('H:i', strtotime($agendamento['hora']));
            $data_formatada = date('d/m/Y', strtotime($agendamento['data']));

            $mail->Body    = "Olá, <strong>{$paciente_nome}</strong>!<br><br>
                              Este é um lembrete da sua consulta agendada para amanhã, dia <strong>{$data_formatada}</strong> às <strong>{$hora_formatada}</strong>.<br><br>
                              Atenciosamente,<br>
                              Equipe da Clínica COEPP FSA.";
            
            $mail->AltBody = "Olá, {$paciente_nome}! Este é um lembrete da sua consulta agendada para amanhã, dia {$data_formatada} às {$hora_formatada}. Atenciosamente, Equipe da Clínica COEPP FSA.";

            $mail->send();
            echo "Lembrete enviado para {$paciente_email}\n";
        }
    }

    echo "Todos os lembretes foram enviados com sucesso!\n";

} catch (Exception $e) {
    echo "Ocorreu um erro: {$mail->ErrorInfo}\n";
}

$stmt->close();
$conexao->close();

?>