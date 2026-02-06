<?php
// Ejecuta una vez para crear la tabla de auditoría
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

try{
    $db->exec("CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        action VARCHAR(255) NOT NULL,
        details TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(user_id), INDEX(action)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Tabla audit_logs creada o ya existe.\n";
}catch(Exception $e){ echo 'Error: '.$e->getMessage(); }

?>
