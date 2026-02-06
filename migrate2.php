<?php
// Script de migración - ejecutar una vez desde navegador
require_once __DIR__ . '/config.php';

try{
    $db = get_db();
    
    // Verificar si la columna 'course_id' existe en exams
    $result = $db->query("SHOW COLUMNS FROM exams LIKE 'course_id'");
    if($result->rowCount() === 0){
        $db->exec("ALTER TABLE exams ADD COLUMN course_id INT AFTER id, ADD FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE");
        echo "✓ Columna 'course_id' agregada a 'exams'.<br>";
    }else{
        echo "✓ 'exams' ya tiene 'course_id'.<br>";
    }
    
} catch (Exception $e){
    echo 'Error: ' . $e->getMessage();
}
?>
