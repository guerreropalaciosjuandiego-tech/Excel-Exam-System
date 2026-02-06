<?php
// Script de migración - ejecutar una vez desde navegador
require_once __DIR__ . '/config.php';

try{
    $db = get_db();
    
    // Verificar si la columna 'type' existe
    $result = $db->query("SHOW COLUMNS FROM courses LIKE 'type'");
    $exists = $result->rowCount() > 0;
    
    if(!$exists){
        $db->exec("ALTER TABLE courses ADD COLUMN type VARCHAR(50) DEFAULT 'material' AFTER uploaded_by");
        echo "✓ Columna 'type' agregada a la tabla 'courses'.";
    }else{
        echo "✓ La columna 'type' ya existe.";
    }
    
} catch (Exception $e){
    echo 'Error: ' . $e->getMessage();
}
?>
