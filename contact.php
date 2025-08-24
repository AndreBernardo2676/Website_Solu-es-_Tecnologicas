<?php
// Contact form handler
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array('success' => false, 'message' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validation
    $errors = array();
    
    if (empty($name)) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (empty($email)) {
        $errors[] = 'Email é obrigatório';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email inválido';
    }
    
    if (empty($message)) {
        $errors[] = 'Mensagem é obrigatória';
    }
    
    if (empty($errors)) {
        
        // Email configuration
        $to = 'contato@techservices.com'; // Substitua pelo seu email
        $subject = 'Nova mensagem do site - TechPro';
        
        // Email body
        $email_body = "
        <html>
        <head>
            <title>Nova mensagem do site</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #3b82f6, #6366f1); color: white; padding: 20px; text-align: center; }
                .content { background: #f8f9fa; padding: 20px; }
                .field { margin-bottom: 15px; }
                .label { font-weight: bold; color: #495057; }
                .value { background: white; padding: 10px; border-radius: 5px; margin-top: 5px; }
                .footer { text-align: center; padding: 20px; color: #6c757d; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>TechPro - Nova Mensagem</h2>
                </div>
                <div class='content'>
                    <div class='field'>
                        <div class='label'>Nome:</div>
                        <div class='value'>" . htmlspecialchars($name) . "</div>
                    </div>
                    <div class='field'>
                        <div class='label'>Email:</div>
                        <div class='value'>" . htmlspecialchars($email) . "</div>
                    </div>
                    " . (!empty($phone) ? "
                    <div class='field'>
                        <div class='label'>Telefone:</div>
                        <div class='value'>" . htmlspecialchars($phone) . "</div>
                    </div>
                    " : "") . "
                    " . (!empty($service) ? "
                    <div class='field'>
                        <div class='label'>Serviço de Interesse:</div>
                        <div class='value'>" . htmlspecialchars($service) . "</div>
                    </div>
                    " : "") . "
                    <div class='field'>
                        <div class='label'>Mensagem:</div>
                        <div class='value'>" . nl2br(htmlspecialchars($message)) . "</div>
                    </div>
                </div>
                <div class='footer'>
                    <p>Esta mensagem foi enviada através do formulário de contato do site TechPro</p>
                    <p>Data: " . date('d/m/Y H:i:s') . "</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Email headers
        $headers = array(
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $email,
            'Reply-To: ' . $email,
            'X-Mailer: PHP/' . phpversion()
        );
        
        // Try to send email
        if (mail($to, $subject, $email_body, implode("\r\n", $headers))) {
            
            // Optional: Save to database or file
            $log_entry = date('Y-m-d H:i:s') . " - Nova mensagem de: $name ($email)\n";
            file_put_contents('contact_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
            
            $response['success'] = true;
            $response['message'] = 'Mensagem enviada com sucesso!';
            
        } else {
            $response['message'] = 'Erro ao enviar email. Tente novamente.';
        }
        
    } else {
        $response['message'] = implode(', ', $errors);
    }
    
} else {
    $response['message'] = 'Método não permitido';
}

// Return JSON response
echo json_encode($response);
?>