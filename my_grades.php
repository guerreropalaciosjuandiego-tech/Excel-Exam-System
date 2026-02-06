<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$stmt = $db->prepare('SELECT * FROM grades WHERE student_id = ? ORDER BY assigned_date DESC');
$stmt->execute([$_SESSION['user']['id']]);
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

// Determinar estado: aprobado >= 3.0, reprobado < 3.0
$status = $final_average >= 3.0 ? 'APROBADO' : 'REPROBADO';
$status_color = $final_average >= 3.0 ? '#10b981' : '#ef4444';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mis calificaciones</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .grades-header {
      background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
    }
    .grades-header h2 {
      margin: 0 0 8px 0;
      font-size: 1.8rem;
    }
    .grades-header p {
      margin: 0;
      opacity: 0.95;
    }
    .grades-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
      margin-bottom: 30px;
    }
    .grade-box {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border-left: 4px solid #6366f1;
    }
    .grade-box.final {
      border-left-color: <?=$status_color?>;
    }
    .grade-label {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 8px;
    }
    .grade-value {
      font-size: 2rem;
      font-weight: 700;
      color: #111;
    }
    .grade-status {
      color: <?=$status_color?>;
      font-weight: 700;
      font-size: 0.9rem;
      margin-top: 6px;
    }
    .grade-percentage {
      color: #999;
      font-size: 0.85rem;
      margin-top: 4px;
    }
    .grades-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .grades-table th {
      background: #f3f4f6;
      padding: 12px;
      text-align: left;
      font-weight: 600;
      border-bottom: 2px solid #e5e7eb;
      color: #111;
    }
    .grades-table td {
      padding: 12px;
      border-bottom: 1px solid #e5e7eb;
    }
    .grades-table tr:hover {
      background: #f9fafb;
    }
    .grades-table tr:last-child td {
      border-bottom: none;
    }
    .exam-badge {
      display: inline-block;
      background: #fef3c7;
      color: #92400e;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .other-badge {
      display: inline-block;
      background: #e0e7ff;
      color: #3730a3;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .grade-num {
      font-weight: 700;
      font-size: 1.1rem;
      color: #111;
    }
    .no-grades {
      background: #f0fdf4;
      border: 1px solid #86efac;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      color: #15803d;
    }
    .back-link {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #6b7280;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
    }
    .back-link:hover {
      background: #4b5563;
    }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <div class="grades-header">
    <h2>📊 Mis Calificaciones</h2>
    <p>Tu promedio se calcula: 25% exámenes + 75% otras calificaciones | Aprobado desde 3.0</p>
  </div>

  <div class="grades-summary">
    <?php if(!empty($exam_grades)): ?>
      <div class="grade-box">
        <div class="grade-label">📝 Promedio Exámenes (25%)</div>
        <div class="grade-value"><?=number_format($exam_average, 2)?></div>
        <div class="grade-percentage"><?=count($exam_grades)?> examen<?=count($exam_grades) != 1 ? 'es' : ''?></div>
      </div>
    <?php endif; ?>

    <?php if(!empty($other_grades)): ?>
      <div class="grade-box">
        <div class="grade-label">📋 Promedio Otras Notas (75%)</div>
        <div class="grade-value"><?=number_format($other_average, 2)?></div>
        <div class="grade-percentage"><?=count($other_grades)?> calificación<?=count($other_grades) != 1 ? 'es' : ''?></div>
      </div>
    <?php endif; ?>

    <div class="grade-box final">
      <div class="grade-label">🎯 Promedio Final</div>
      <div class="grade-value"><?=number_format($final_average, 2)?></div>
      <div class="grade-status"><?=$status?></div>
      <div class="grade-percentage"><?=$final_average >= 3.0 ? '✓ Aprobado' : '✗ Reprobado'?> (desde 3.0)</div>
    </div>
  </div>

  <?php if(empty($grades)): ?>
    <div class="no-grades">
      <h3 style="margin: 0 0 10px 0;">📭 No tienes calificaciones registradas</h3>
      <p style="margin: 0;">Tus calificaciones aparecerán aquí cuando los profesores las asignen.</p>
    </div>
  <?php else: ?>
    <h3 style="color: #111; margin: 30px 0 16px 0;">Detalle de Calificaciones</h3>
    <table class="grades-table">
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Descripción</th>
          <th>Calificación</th>
          <th>Estado</th>
          <th>Notas</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($grades as $g): ?>
          <tr>
            <td>
              <?php if(!empty($g['exam_id'])): ?>
                <span class="exam-badge">Examen</span>
              <?php else: ?>
                <span class="other-badge">Otra</span>
              <?php endif; ?>
            </td>
            <td>
              <?php
                if($g['exam_id']){
                  $stmt = $db->prepare('SELECT title FROM exams WHERE id = ?');
                  $stmt->execute([$g['exam_id']]);
                  $exam = $stmt->fetch(PDO::FETCH_ASSOC);
                  echo htmlspecialchars($exam['title'] ?? 'Examen');
                }else {
                  echo 'Calificación general';
                }
              ?>
            </td>
            <td>
              <span class="grade-num"><?=number_format($g['grade'], 1)?>/5.0</span>
            </td>
            <td style="color: <?=$g['grade'] >= 3.0 ? '#10b981' : '#ef4444'?>; font-weight: 600;">
              <?=$g['grade'] >= 3.0 ? '✓ Aprobado' : '✗ Reprobado'?>
            </td>
            <td style="color: #666; font-size: 0.9rem;">
              <?=htmlspecialchars($g['notes'] ?? '-')?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <a href="dashboard.php" class="back-link">← Volver al Panel</a>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
