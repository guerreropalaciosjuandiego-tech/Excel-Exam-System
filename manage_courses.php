<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$stmt = $db->prepare('SELECT * FROM courses WHERE uploaded_by = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user']['id']]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gestionar Cursos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Gestionar Cursos</h2>
  <p><a class="btn" href="upload.php">+ Nuevo curso</a></p>

  <?php if(empty($courses)): ?>
    <p>No has creado cursos aún.</p>
  <?php else: ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:16px;">
      <?php foreach($courses as $c): 
        $stmt = $db->prepare('SELECT COUNT(DISTINCT student_id) FROM grades WHERE course_id = ?');
        $stmt->execute([$c['id']]);
        $alumnosCal = $stmt->fetchColumn();
        
        $stmt = $db->prepare('SELECT COUNT(*) FROM exams WHERE course_id = ?');
        $stmt->execute([$c['id']]);
        $examenes = $stmt->fetchColumn();
      ?>
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
          <h3 style="margin:0 0 8px; color:#111;"><?=htmlspecialchars($c['title'])?></h3>
          <p style="color:#666; font-size:0.9rem; margin:0 0 12px;">
            <?=htmlspecialchars(substr($c['description'] ?? '', 0, 60))?>
          </p>
          
          <div style="background:#f3f4f6; padding:10px; border-radius:6px; margin-bottom:12px; font-size:0.9rem;">
            <p style="margin:4px 0;">📚 <?=$examenes?> examen(es)</p>
            <p style="margin:4px 0;">👥 <?=$alumnosCal?> alumno(s) con calificaciones</p>
          </div>

          <div style="display:flex; gap:8px;">
            <a href="course_students.php?id=<?=$c['id']?>" style="flex:1; background:#3b82f6; color:#fff; padding:8px; border-radius:6px; text-decoration:none; text-align:center; font-size:0.9rem;">
              Ver alumnos
            </a>
            <a href="course_exams.php?id=<?=$c['id']?>" style="flex:1; background:#f59e0b; color:#fff; padding:8px; border-radius:6px; text-decoration:none; text-align:center; font-size:0.9rem;">
              Exámenes
            </a>
            <a href="delete_course.php?course_id=<?=$c['id']?>" style="flex:1; background:#ef4444; color:#fff; padding:8px; border-radius:6px; text-decoration:none; text-align:center; font-size:0.9rem;">Eliminar</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <p style="margin-top:20px;"><a href="dashboard.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
