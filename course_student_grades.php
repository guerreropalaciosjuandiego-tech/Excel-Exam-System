<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$course_id = $_GET['course_id'] ?? 0;
$student_id = $_GET['student_id'] ?? 0;

$stmt = $db->prepare('SELECT * FROM courses WHERE id = ? AND uploaded_by = ?');
$stmt->execute([$course_id, $_SESSION['user']['id']]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$course){ header('Location: manage_courses.php'); exit; }

$stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$student){ header('Location: course_students.php?id='.$course_id); exit; }

// Obtener calificaciones del alumno en este curso
$stmt = $db->prepare('
  SELECT g.*, e.title as exam_title
  FROM grades g
  LEFT JOIN exams e ON g.exam_id = e.id
  WHERE g.student_id = ? AND g.course_id = ?
  ORDER BY g.assigned_date DESC
');
$stmt->execute([$student_id, $course_id]);
$grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separar calificaciones de exámenes y otras calificaciones
$exam_grades = array_filter($grades, fn($g) => !empty($g['exam_id']));
$other_grades = array_filter($grades, fn($g) => empty($g['exam_id']));

// Calcular promedio de exámenes (25% de la nota final)
$exam_average = 0;
if(!empty($exam_grades)){
    $exam_sum = array_sum(array_map(fn($g) => $g['grade'], $exam_grades));
    $exam_average = $exam_sum / count($exam_grades);
}

// Calcular promedio de otras calificaciones (75% de la nota final)
$other_average = 0;
if(!empty($other_grades)){
    $other_sum = array_sum(array_map(fn($g) => $g['grade'], $other_grades));
    $other_average = $other_sum / count($other_grades);
}

// Calcular promedio final: 25% exámenes + 75% otras calificaciones
$final_average = ($exam_average * 0.25) + ($other_average * 0.75);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Calificaciones - <?=htmlspecialchars($student['name'])?></title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .grades-table { width:100%; border-collapse:collapse; margin-top:16px; }
    .grades-table th, .grades-table td { padding:10px; text-align:left; border-bottom:1px solid #e5e7eb; }
    .grades-table th { background:#f3f4f6; font-weight:600; }
    .grades-table tr:hover { background:#f9fafb; }
    .grade-badge { padding:4px 8px; border-radius:4px; font-weight:600; color:#fff; }
    .grade-pass { background:#10b981; }
    .grade-fail { background:#ef4444; }
    .summary { background:#f0fdf4; border:1px solid #86efac; border-radius:8px; padding:16px; margin:20px 0; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Calificaciones de <?=htmlspecialchars($student['name'])?></h2>
  <p style="color:#666;"><?=htmlspecialchars($student['email'])?></p>

  <p><a href="course_students.php?id=<?=$course_id?>">← Volver a alumnos</a></p>

  <div class="summary">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:16px; margin:20px 0;">
          <!-- Caja 1: Promedio de Exámenes (25%) -->
          <div style="background:#fef3c7; border:2px solid #f59e0b; border-radius:8px; padding:16px;">
            <p style="margin:0 0 8px; font-size:0.9em; color:#666; text-transform:uppercase; font-weight:600;">Exámenes</p>
            <p style="margin:0 0 8px; font-size:2em; color:#f59e0b; font-weight:700;"><?=number_format($exam_average, 2)?></p>
            <p style="margin:0; font-size:0.85em; color:#666;">Peso: 25% de la nota final</p>
          </div>
          
          <!-- Caja 2: Promedio de Otras Calificaciones (75%) -->
          <div style="background:#dbeafe; border:2px solid #3b82f6; border-radius:8px; padding:16px;">
            <p style="margin:0 0 8px; font-size:0.9em; color:#666; text-transform:uppercase; font-weight:600;">Otras Calificaciones</p>
            <p style="margin:0 0 8px; font-size:2em; color:#3b82f6; font-weight:700;"><?=number_format($other_average, 2)?></p>
            <p style="margin:0; font-size:0.85em; color:#666;">Peso: 75% de la nota final</p>
          </div>
          
          <!-- Caja 3: Promedio Final -->
          <div style="background:<?=$final_average >= 3.0 ? '#d1fae5' : '#fee2e2'?>; border:2px solid <?=$final_average >= 3.0 ? '#10b981' : '#ef4444'?>; border-radius:8px; padding:16px;">
            <p style="margin:0 0 8px; font-size:0.9em; color:#666; text-transform:uppercase; font-weight:600;">Nota Final</p>
            <p style="margin:0 0 8px; font-size:2em; color:<?=$final_average >= 3.0 ? '#10b981' : '#ef4444'?>; font-weight:700;"><?=number_format($final_average, 2)?></p>
            <p style="margin:0; font-size:0.85em; font-weight:600; color:<?=$final_average >= 3.0 ? '#10b981' : '#ef4444'?>;">
              <?=$final_average >= 3.0 ? '✓ APROBADO' : '✗ REPROBADO'?>
            </p>
          </div>
        </div>

  <?php if(empty($grades)): ?>
    <p style="color:#999;">No hay calificaciones registradas para este alumno.</p>
  <?php else: ?>
    <table class="grades-table">
      <thead>
          <tr>
            <th>Tipo</th>
            <th>Examen / Descripción</th>
            <th>Calificación</th>
            <th>Notas</th>
            <th>Fecha</th>
          </tr>
      </thead>
      <tbody>
          <?php foreach($grades as $g): ?>
            <tr>
              <td>
                <span class="grade-badge <?=!empty($g['exam_id']) ? 'grade-pass' : 'grade-fail'?>" style="background:<?=!empty($g['exam_id']) ? '#f59e0b' : '#3b82f6'?>; padding:4px 8px; border-radius:4px; font-size:0.85em;">
                  <?=!empty($g['exam_id']) ? 'Examen' : 'Otra'?>
                </span>
              </td>
              <td><?=htmlspecialchars($g['exam_title'] ?? 'Calificación manual')?></td>
              <td>
                <span class="grade-badge <?=$g['grade'] >= 3.0 ? 'grade-pass' : 'grade-fail'?>">
                  <?=$g['grade']?>/5.0
                </span>
              </td>
              <td><?=htmlspecialchars($g['notes'] ?? '-')?></td>
              <td><?=date('d/m/Y H:i', strtotime($g['assigned_date']))?></td>
            </tr>
          <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
