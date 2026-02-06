<?php
// Ejecuta una vez para añadir la columna auto_graded a exam_attempts
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

try{
    $db->exec("ALTER TABLE exam_attempts ADD COLUMN IF NOT EXISTS auto_graded TINYINT(1) DEFAULT 0 AFTER score;");
    echo "Columna auto_graded añadida o ya existe.\n";
}catch(Exception $e){
    // Algunos MySQL no soportan IF NOT EXISTS en ALTER; intentar comprobar
    try{
        $cols = $db->query("SHOW COLUMNS FROM exam_attempts LIKE 'auto_graded'")->fetchAll();
        if(empty($cols)){
            $db->exec("ALTER TABLE exam_attempts ADD COLUMN auto_graded TINYINT(1) DEFAULT 0 AFTER score");
            echo "Columna auto_graded añadida.\n";
        }else{
            echo "Columna auto_graded ya existe.\n";
        }
    }catch(Exception $ex){ echo 'Error: '.$ex->getMessage(); }
}

?>
