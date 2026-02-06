<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$student_id = $_GET['id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;

$stmt = $db->prepare('SELECT * FROM users WHERE id = ? AND role = "student"');
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$student){ 
  header('Location: ' . ($course_id ? 'course_students.php?id='.$course_id : 'list_students.php'));
  exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  try {
    // Iniciar transacción
    $db->beginTransaction();
    
    // Eliminar calificaciones
    $stmt = $db->prepare('DELETE FROM grades WHERE student_id = ?');
    $stmt->execute([$student_id]);
    
    // Eliminar intentos de examen
    $stmt = $db->prepare('DELETE FROM exam_attempts WHERE student_id = ?');
    $stmt->execute([$student_id]);
    
    // Eliminar usuario
    $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$student_id]);
    
    $db->commit();
    
    // Redirigir
    if($course_id){
      header('Location: course_students.php?id='.$course_id);
    } else {
      header('Location: list_students.php');
    }
    exit;
  } catch(Exception $e){
    $db->rollBack();
    $error = 'Error al eliminar: ' . $e->getMessage();
  }
}

$redirect = $course_id ? 'course_students.php?id='.$course_id : 'list_students.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Eliminar alumno</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .warning-box { background:#fef3c7; border:1px solid #fde68a; border-radius:8px; padding:16px; margin:20px 0; }
    .warning-box h3 { color:#92400e; margin:0 0 8px; }
    .warning-box p { color:#78350f; margin:0 0 4px; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Eliminar alumno</h2>

  <p><a href="<?=$redirect?>">← Cancelar</a></p>

  <div class="warning-box">
    <h3>⚠️ Advertencia</h3>
    <p><strong>Alumno:</strong> <?=htmlspecialchars($student['name'])?></p>
    <p><strong>Email:</strong> <?=htmlspecialchars($student['email'])?></p>
    <p style="color:#991b1b; margin-top:12px;">
      <strong>Esta acción eliminará al alumno y todos sus datos (calificaciones, intentos de examen, etc.).</strong>
      Esta acción no se puede deshacer.
    </p>
  </div>

  <form method="POST" style="margin-bottom:20px;">
    <button type="submit" style="background:#ef4444; color:#fff; padding:10px 16px; border:none; border-radius:6px; cursor:pointer; font-weight:600;">
      Eliminar alumno
    </button>
    <a href="<?=$redirect?>" style="margin-left:8px; background:#6b7280; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none; font-weight:600;">
      Cancelar
    </a>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
