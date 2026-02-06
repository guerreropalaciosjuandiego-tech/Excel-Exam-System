<?php
// Test email sending
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/send_mail.php';

echo "=== Prueba de envío de email ===\n";
echo "EMAIL_FROM: " . $EMAIL_FROM . "\n";
echo "SMTP_USER: " . $SMTP_USER . "\n";
echo "SMTP_HOST: " . $SMTP_HOST . "\n";
echo "SMTP_PORT: " . $SMTP_PORT . "\n";
echo "ENABLE_EMAIL: " . ($ENABLE_EMAIL ? 'true' : 'false') . "\n\n";

if(!$ENABLE_EMAIL){
    echo "⚠️ EMAIL DESHABILITADO en config.php\n";
    echo "Cambiar \$ENABLE_EMAIL = true;\n";
    exit;
}

$test_email = $EMAIL_FROM; // Enviar a la misma dirección para probar
$subject = "Prueba de email LMS Excel";
$body = "<html><body>";
$body .= "<h2>Esto es una prueba</h2>";
$body .= "<p>Si recibes este email, el sistema de notificaciones funciona correctamente.</p>";
$body .= "<p>Hora: " . date('d/m/Y H:i:s') . "</p>";
$body .= "</body></html>";

echo "Enviando email de prueba a: $test_email\n";
$result = send_email($test_email, $subject, $body, true);

if($result){
    echo "✓ Email enviado exitosamente\n";
}else{
    echo "✗ Error al enviar email\n";
    echo "Verifica:\n";
    echo "1. Las credenciales de Gmail en config.php\n";
    echo "2. Que uses contraseña de aplicación (https://support.google.com/accounts/answer/185833)\n";
    echo "3. Que la cuenta de Gmail tenga 2FA habilitado\n";
}

?>
