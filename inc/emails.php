<?php

function getEmailBody($name) {
    $path = __DIR__.'/../_emails/'.$name.'.php';

    if(!file_exists($path)) {
        return null;
    }
    // Start output buffering
    ob_start();

    // Include the PHP file. This will execute it, and any output will be captured by the buffer
    include $path;

    // Get the contents of the output buffer
    $output = ob_get_contents();

    // End output buffering and clean the buffer
    ob_end_clean();

    return $output;
}


function getEmailTemplate($data = []) {

    $path = __DIR__.'/../_emails/template.php';

    if(!file_exists($path)) {
        return null;
    }

    // Start output buffering
    ob_start();

    // Include the PHP file. This will execute it, and any output will be captured by the buffer
    include $path;

    // Get the contents of the output buffer
    $html = ob_get_contents();

    // End output buffering and clean the buffer
    ob_end_clean();

    if(!empty($data['content'])) {
        $html = str_replace('{{content}}', $data['content'], $html);
    }

    if(!empty($data['title'])) {
        $html = str_replace('{{title}}', $data['title'], $html);
    } else {
        $html = str_replace('{{title}}', 'Welcome to eduGPT.com', $html);
    }

    return $html;
}

function sendEmail($fields) {
    global $config;
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Configurações do servidor
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->SMTPDebug = 0; //Debug
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => $config->smtp_verify_peer == 1 ? true : false,
                'verify_peer_name' => $config->smtp_verify_peer_name == 1 ? true : false,
                'allow_self_signed' => $config->smtp_allow_self_signed == 1 ? true : false
            )
        );
        if (!empty($config->smtp_secure)) {
            $mail->SMTPSecure = $config->smtp_secure;
        }
        $mail->CharSet = $config->smtp_charset;
        $mail->isSMTP();
        $mail->Host = $config->smtp_host;
        $mail->SMTPAuth = ($config->smtp_auth == 1) ? true : false;
        $mail->Username = $config->smtp_username;
        $mail->Password = $config->smtp_password;
        $mail->Port = $config->smtp_port;


        $mail->setFrom($config->smtp_from, $config->smtp_from_name);
        $mail->addAddress($fields['email'], $fields['recipient_name']);

        // Conteúdo do e-mail
        $mail->isHTML(true);
        $mail->Subject = $fields['subject'];

        if($fields['type'] == 'reset_password_code'){
            $fields['content'] = str_replace('{{code}}', $fields['reset_password_code'], $config->email_template_recovery_code);
        }

        if(!empty($fields['content'])) {
            $mail->Body = getEmailTemplate($fields);
        }

        $mail->send();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {

        return false;
    }
}