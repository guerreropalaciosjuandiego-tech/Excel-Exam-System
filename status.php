<?php
// Script de verificación de estado del sistema
require_once __DIR__ . '/config.php';

try {
    $db = get_db();
    
    echo '<h1>✅ Estado del Sistema</h1>';
    
    // Verificar tablas
    echo '<h2>Tablas de Base de Datos</h2>';
    $tables = ['users', 'courses', 'exams', 'exam_questions', 'exam_attempts', 'grades'];
    $result = $db->query("SHOW TABLES");
    $existing_tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    foreach($tables as $table) {
        $status = in_array($table, $existing_tables) ? '✅' : '❌';
        echo "$status $table<br>";
    }
    
    // Verificar columnas en exams
    echo '<h2>Estructura de tabla "exams"</h2>';
    $result = $db->query("SHOW COLUMNS FROM exams");
    $columns = $result->fetchAll(PDO::FETCH_ASSOC);
    echo '<table border="1" cellpadding="5">';
    echo '<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th></tr>';
    foreach($columns as $col) {
        echo '<tr>';
        echo '<td>'.$col['Field'].'</td>';
        echo '<td>'.$col['Type'].'</td>';
        echo '<td>'.$col['Null'].'</td>';
        echo '<td>'.$col['Key'].'</td>';
        echo '</tr>';
    }
    echo '</table>';
    
    // Contar datos
    echo '<h2>Datos en Base de Datos</h2>';
    $tables_with_data = [
        'users' => 'Usuarios',
        'courses' => 'Cursos',
        'exams' => 'Exámenes',
        'exam_attempts' => 'Intentos de Examen',
        'grades' => 'Calificaciones'
    ];
    
    foreach($tables_with_data as $table => $label) {
        $result = $db->query("SELECT COUNT(*) FROM $table");
        $count = $result->fetchColumn();
        echo "$label: <strong>$count</strong><br>";
    }
    
    // Verificar cursos
    echo '<h2>Cursos Existentes</h2>';
    $result = $db->query("SELECT c.id, c.title, u.name as profesor, COUNT(e.id) as exams FROM courses c LEFT JOIN users u ON c.uploaded_by = u.id LEFT JOIN exams e ON e.course_id = c.id GROUP BY c.id");
    $courses = $result->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($courses)) {
        echo '<p style="color:orange;">Sin cursos. Use "Subir Material" para crear uno.</p>';
    } else {
        echo '<table border="1" cellpadding="5">';
        echo '<tr><th>ID</th><th>Título</th><th>Profesor</th><th>Exámenes</th></tr>';
        foreach($courses as $c) {
            echo '<tr>';
            echo '<td>'.$c['id'].'</td>';
            echo '<td>'.$c['title'].'</td>';
            echo '<td>'.($c['profesor'] ?? 'Sin asignar').'</td>';
            echo '<td>'.$c['exams'].'</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
    // Verificar exámenes con course_id
    echo '<h2>Exámenes - Verificación de course_id</h2>';
    $result = $db->query("SELECT id, course_id, title, created_by FROM exams");
    $exams = $result->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($exams)) {
        echo '<p>Sin exámenes en la base de datos.</p>';
    } else {
        echo '<table border="1" cellpadding="5">';
        echo '<tr><th>ID</th><th>course_id</th><th>Título</th><th>Estado</th></tr>';
        foreach($exams as $e) {
            $status = $e['course_id'] ? '✅' : '⚠️ Sin curso asignado';
            echo '<tr>';
            echo '<td>'.$e['id'].'</td>';
            echo '<td>'.$e['course_id'].'</td>';
            echo '<td>'.$e['title'].'</td>';
            echo '<td>'.$status.'</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
    echo '<hr>';
    echo '<p><strong>✅ Sistema listo.</strong> Ejecute migrate2.php si es necesario.</p>';
    
} catch (Exception $e) {
    echo '<h1>❌ Error</h1>';
    echo '<p>'.htmlspecialchars($e->getMessage()).'</p>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Estado del Sistema</title>
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 20px auto; }
        h1 { color: #333; }
        h2 { color: #666; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        table th { background: #f0f0f0; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
