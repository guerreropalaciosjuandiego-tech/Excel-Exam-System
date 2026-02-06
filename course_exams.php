<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$course_id = $_GET['id'] ?? 0;
$stmt = $db->prepare('SELECT * FROM courses WHERE id = ? AND uploaded_by = ?');
$stmt->execute([$course_id, $_SESSION['user']['id']]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$course){ header('Location: manage_courses.php'); exit; }

// Obtener exámenes del curso
$stmt = $db->prepare('
  SELECT e.*, COUNT(ea.id) as intentos
  FROM exams e
  LEFT JOIN exam_attempts ea ON e.id = ea.exam_id
  WHERE e.course_id = ?
  GROUP BY e.id
  ORDER BY e.created_at DESC
');
$stmt->execute([$course_id]);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Exámenes - <?=htmlspecialchars($course['title'])?></title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .exams-list { margin-top:20px; }
    .exam-card { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px; margin-bottom:12px; }
    .exam-card h4 { margin:0 0 8px; color:#111; }
    .exam-card p { color:#666; margin:4px 0; font-size:0.9rem; }
    .exam-actions { display:flex; gap:8px; margin-top:12px; }
    .btn { padding:8px 12px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; font-size:0.9rem; }
    .btn-primary { background:#3b82f6; color:#fff; }
    .btn-secondary { background:#6b7280; color:#fff; }
    .btn-success { background:#10b981; color:#fff; }
    .btn-danger { background:#ef4444; color:#fff; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2><?=htmlspecialchars($course['title'])?> - Exámenes</h2>

  <p><a href="manage_courses.php">← Volver a cursos</a></p>
  
  <p>
    <form action="create_exam.php" method="GET" style="display:inline;">
      <input type="hidden" name="course_id" value="<?=$course_id?>">
      <button type="submit" class="btn btn-primary">+ Nuevo examen</button>
    </form>
  </p>

  <div class="exams-list">
    <?php if(empty($exams)): ?>
      <p style="color:#999;">No hay exámenes en este curso.</p>
    <?php else: ?>
      <?php foreach($exams as $e): ?>
        <div class="exam-card">
          <h4><?=htmlspecialchars($e['title'])?></h4>
          <p><?=htmlspecialchars($e['description'])?></p>
          <p>
            <strong>Estado:</strong> <?=$e['enabled'] ? '<span style="color:#10b981;">✓ Habilitado</span>' : '<span style="color:#ef4444;">✗ Deshabilitado</span>'?>
            | <strong>Intentos:</strong> <?=$e['intentos']?>
          </p>
          <div class="exam-actions">
            <a href="view_exam_attempts.php?id=<?=$e['id']?>" class="btn btn-success">Ver respuestas</a>
            <a href="edit_exam.php?id=<?=$e['id']?>" class="btn btn-secondary">Editar</a>
            <a href="toggle_exam.php?id=<?=$e['id']?>&redirect=course_exams&course_id=<?=$course_id?>" class="btn btn-secondary">
              <?=$e['enabled'] ? 'Deshabilitar' : 'Habilitar'?>
            </a>
            <a href="delete_exam.php?exam_id=<?=$e['id']?>" class="btn btn-secondary" style="background:#ef4444; color:#fff;">Eliminar</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
