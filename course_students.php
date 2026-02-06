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

// Obtener alumnos con calificaciones en este curso
$stmt = $db->prepare('
  SELECT DISTINCT u.id, u.name, u.email,
    AVG(g.grade) as promedio,
    COUNT(g.id) as calificaciones
  FROM users u
  LEFT JOIN grades g ON u.id = g.student_id AND g.course_id = ?
  WHERE u.role = "student"
  GROUP BY u.id
  ORDER BY u.name
');
$stmt->execute([$course_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Alumnos de <?=htmlspecialchars($course['title'])?></title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .students-table { width:100%; border-collapse:collapse; margin-top:16px; }
    .students-table th, .students-table td { padding:10px; text-align:left; border-bottom:1px solid #e5e7eb; }
    .students-table th { background:#f3f4f6; font-weight:600; }
    .students-table tr:hover { background:#f9fafb; }
    .btn-sm { padding:4px 8px; font-size:0.85rem; border:none; border-radius:4px; cursor:pointer; }
    .btn-edit { background:#3b82f6; color:#fff; text-decoration:none; }
    .btn-delete { background:#ef4444; color:#fff; text-decoration:none; }
    .btn-grades { background:#10b981; color:#fff; text-decoration:none; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2><?=htmlspecialchars($course['title'])?> - Alumnos</h2>

  <p><a href="manage_courses.php">← Volver a cursos</a></p>

  <?php if(empty($students)): ?>
    <p style="color:#999;">No hay alumnos registrados.</p>
  <?php else: ?>
    <table class="students-table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Email</th>
          <th>Calificaciones</th>
          <th>Promedio</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?=htmlspecialchars($s['name'])?></td>
            <td><?=htmlspecialchars($s['email'])?></td>
            <td><?=$s['calificaciones'] ?? 0?></td>
            <td><?=$s['promedio'] ? round($s['promedio'], 2) : '-'?></td>
            <td style="display:flex; gap:4px;">
              <a href="course_student_grades.php?course_id=<?=$course_id?>&student_id=<?=$s['id']?>" class="btn-sm btn-grades">
                Calificaciones
              </a>
              <a href="edit_student.php?id=<?=$s['id']?>" class="btn-sm btn-edit">Editar</a>
              <a href="delete_student.php?id=<?=$s['id']?>&course_id=<?=$course_id?>" class="btn-sm btn-delete" onclick="return confirm('¿Eliminar alumno?');">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
