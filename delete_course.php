<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$course_id = intval($_GET['course_id'] ?? 0);
if($course_id <= 0){ header('Location: manage_courses.php'); exit; }

$stmt = $db->prepare('SELECT * FROM courses WHERE id = ? AND uploaded_by = ?');
$stmt->execute([$course_id, $_SESSION['user']['id']]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$course){ header('Location: manage_courses.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Borrar archivo físico si existe
    if(!empty($course['filename'])){
        $path = __DIR__ . '/uploads/' . $course['filename'];
        if(file_exists($path)) @unlink($path);
    }

    // Borrar curso (las FK se encargan de cascada sobre exams, exam_attempts)
    $del = $db->prepare('DELETE FROM courses WHERE id = ? AND uploaded_by = ?');
    $del->execute([$course_id, $_SESSION['user']['id']]);

    // Registrar auditoría
    try{
      $log = $db->prepare('INSERT INTO audit_logs (user_id, action, details) VALUES (?,?,?)');
      $log->execute([$_SESSION['user']['id'], 'delete_course', json_encode(['course_id'=>$course_id,'title'=>$course['title']])]);
    }catch(Exception $e){ /* no bloquear la operación por logging */ }

    header('Location: manage_courses.php?deleted=1');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Eliminar Curso</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Eliminar curso: <?=htmlspecialchars($course['title'])?></h2>
  <p style="color:#666;">¿Estás seguro de que deseas eliminar este curso? Esta acción eliminará automáticamente exámenes y registros relacionados.</p>

  <form method="post">
    <button style="background:#ef4444; color:#fff; padding:10px 14px; border-radius:6px; border:none; cursor:pointer;">Sí, eliminar curso</button>
    <a href="manage_courses.php" style="margin-left:12px;">Cancelar</a>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
