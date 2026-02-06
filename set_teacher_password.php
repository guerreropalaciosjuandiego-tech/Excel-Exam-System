<?php
// Ejecuta este script una vez para cambiar la contraseña del profesor de ejemplo a '1234'
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }


$pw = '1234';
$hash = password_hash($pw, PASSWORD_DEFAULT);

// Actualizar todos los usuarios con rol 'teacher'
$stmt = $db->prepare('UPDATE users SET password_hash = ? WHERE role = ?');
$stmt->execute([$hash, 'teacher']);

$rows = $stmt->rowCount();
if($rows > 0) echo "Contraseña de $rows usuario(s) con rol 'teacher' actualizada a '1234' (hashed).\n";
else echo "No se encontraron usuarios con rol 'teacher' o la contraseña ya era igual.\n";

// Registrar en auditoría que se ejecutó el script (user_id null porque fue por script)
try{
	$stmt2 = $db->prepare('INSERT INTO audit_logs (user_id, action, details) VALUES (?,?,?)');
	$stmt2->execute([null, 'set_teacher_password_script', json_encode(['updated'=>$rows,'by'=>'script'])]);
}catch(Exception $e){ /* ignore */ }

?>