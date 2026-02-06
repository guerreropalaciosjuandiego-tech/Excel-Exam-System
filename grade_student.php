<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$student_id = intval($_GET['student_id'] ?? 0);
$stmt = $db->prepare('SELECT name, email FROM users WHERE id = ? AND role = "student"');
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$student){ die('Alumno no encontrado.'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $grade = floatval($_POST['grade'] ?? 0);
    if($grade < 0 || $grade > 5){ $error = 'La calificación debe ser entre 0 y 5.'; }
    else{
        $stmt = $db->prepare('INSERT INTO grades (student_id,course_id,grade,notes,assigned_by,assigned_date) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$student_id, $_POST['course_id'] ?? null, $grade, $_POST['notes'] ?? '', $_SESSION['user']['id'], date('Y-m-d H:i:s')]);
        $success = 'Calificación guardada.';
    }
}

$stmt = $db->prepare('SELECT * FROM grades WHERE student_id = ? ORDER BY assigned_date DESC');
$stmt->execute([$student_id]);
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
  <title>Calificar alumno</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Calificar: <?=htmlspecialchars($student['name'])?></h2>

  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <?php if(!empty($success)) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>

  <form method="post" style="margin-bottom:20px;">
    <label>Calificación (0 - 5)</label>
    <input type="number" name="grade" step="0.1" min="0" max="5" required>

    <label>Notas</label>
    <textarea name="notes"></textarea>

    <button>Agregar calificación</button>
  </form>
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

  <h3>Calificaciones del alumno</h3>
  <?php if(empty($grades)): ?>
    <p>Sin calificaciones.</p>
  <?php else: ?>
    <table style="width:100%; border-collapse:collapse;">
      <tr style="background:#f0f5ff; border-bottom:2px solid #ddd;">
          <th style="padding:8px; text-align:left;">Tipo</th>
          <th style="padding:8px; text-align:left;">Calificación</th>
          <th style="padding:8px; text-align:left;">Notas</th>
          <th style="padding:8px; text-align:left;">Fecha</th>
        </tr>
      <?php foreach($grades as $g): ?>
        <tr style="border-bottom:1px solid #eee;">
          <td style="padding:8px;">
            <span style="background:<?=!empty($g['exam_id']) ? '#f59e0b' : '#3b82f6'?>; color:#fff; padding:4px 8px; border-radius:4px; font-size:0.85em;">
              <?=!empty($g['exam_id']) ? 'Examen' : 'Otra'?>
            </span>
          </td>
          <td style="padding:8px;"><strong><?=number_format($g['grade'], 1)?></strong> <?=$g['grade'] >= 3.0 ? '✓' : '✗'?></td>
          <td style="padding:8px;"><?=htmlspecialchars($g['notes'] ?? '')?></td>
          <td style="padding:8px;"><?=date('d/m/Y', strtotime($g['assigned_date']))?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <p style="margin-top:16px;"><a href="list_students.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
