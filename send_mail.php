<?php
/**
 * Envía un email a través de SMTP (Gmail) usando socket
 * Funciona sin dependencias externas
 */

function send_email($to, $subject, $body, $is_html = true){
    global $ENABLE_EMAIL, $EMAIL_FROM, $EMAIL_FROM_NAME, $SMTP_HOST, $SMTP_PORT, $SMTP_USER, $SMTP_PASS;

    if(!$ENABLE_EMAIL){
        return true; // Email deshabilitado
    }

    // Usar fsockopen para conectar directamente a SMTP sin PHPMailer
    return send_email_smtp_socket($to, $subject, $body, $is_html);
}

function send_email_smtp_socket($to, $subject, $body, $is_html = true){
    global $EMAIL_FROM, $EMAIL_FROM_NAME, $SMTP_HOST, $SMTP_PORT, $SMTP_USER, $SMTP_PASS;

    try{
        // Conectar al servidor SMTP
        $socket = fsockopen($SMTP_HOST, $SMTP_PORT, $errno, $errstr, 10);
        if(!$socket){
            error_log("SMTP Error: $errstr ($errno)");
            return false;
        }

        $out = "";
        
        // Lectura de respuesta del servidor
        $response = fgets($socket, 1024);
        if(strpos($response, '220') === false){
            fclose($socket);
            return false;
        }

        // EHLO
        $out .= "EHLO " . gethostname() . "\r\n";
        fwrite($socket, $out);
        $response = smtp_read_response($socket);
        
        // STARTTLS
        fwrite($socket, "STARTTLS\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '220') === false){
            fclose($socket);
            return false;
        }

        // Convertir a conexión segura
        if(!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)){
            fclose($socket);
            return false;
        }

        // AUTH LOGIN
        fwrite($socket, "AUTH LOGIN\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '334') === false){
            fclose($socket);
            return false;
        }

        // Enviar usuario codificado en base64
        fwrite($socket, base64_encode($SMTP_USER) . "\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '334') === false){
            fclose($socket);
            return false;
        }

        // Enviar contraseña codificada en base64
        fwrite($socket, base64_encode($SMTP_PASS) . "\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '235') === false){
            error_log("SMTP AUTH failed: $response");
            fclose($socket);
            return false;
        }

        // MAIL FROM
        fwrite($socket, "MAIL FROM: <{$EMAIL_FROM}>\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '250') === false){
            fclose($socket);
            return false;
        }

        // RCPT TO
        fwrite($socket, "RCPT TO: <{$to}>\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '250') === false){
            fclose($socket);
            return false;
        }

        // DATA
        fwrite($socket, "DATA\r\n");
        $response = fgets($socket, 1024);
        if(strpos($response, '354') === false){
            fclose($socket);
            return false;
        }

        // Construir headers
        $headers = "From: {$EMAIL_FROM_NAME} <{$EMAIL_FROM}>\r\n";
        $headers .= "To: {$to}\r\n";
        $headers .= "Subject: " . mime_encode_header($subject) . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        if($is_html){
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        }else{
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        }
        $headers .= "Content-Transfer-Encoding: 8bit\r\n";
        $headers .= "\r\n";

        // Enviar mensaje
        fwrite($socket, $headers . $body . "\r\n.\r\n");
        $response = fgets($socket, 1024);
        
        if(strpos($response, '250') === false){
            fclose($socket);
            return false;
        }

        // QUIT
        fwrite($socket, "QUIT\r\n");
        fclose($socket);
        return true;

    }catch(Exception $e){
        error_log("Email error: " . $e->getMessage());
        return false;
    }
}

function smtp_read_response($socket){
    $response = "";
    while($line = fgets($socket, 1024)){
        $response .= $line;
        if(substr($line, 3, 1) === ' ') break;
    }
    return $response;
}

function mime_encode_header($str){
    if(preg_match('/[^\x00-\x7F]/', $str)){
        return '=?UTF-8?B?' . base64_encode($str) . '?=';
    }
    return $str;
}

?>
