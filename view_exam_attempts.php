<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$exam_id = intval($_GET['id'] ?? $_GET['exam_id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM exams WHERE id = ?');
$stmt->execute([$exam_id]);
$exam = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$exam){ die('Examen no encontrado.'); }

$stmt = $db->prepare('SELECT * FROM exam_attempts WHERE exam_id = ? ORDER BY attempt_date DESC');
$stmt->execute([$exam_id]);
$attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Respuestas del examen</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2><?=htmlspecialchars($exam['title'])?></h2>
  <p>Respuestas de alumnos</p>

  <?php if(empty($attempts)): ?>
    <p>No hay respuestas aún.</p>
  <?php else: ?>
    <table style="width:100%; border-collapse:collapse;">
      <tr style="background:#f0f5ff; border-bottom:2px solid #ddd;">
        <th style="padding:8px; text-align:left;">Alumno</th>
        <th style="padding:8px; text-align:left;">Fecha</th>
        <th style="padding:8px; text-align:center;">Calificación</th>
        <th style="padding:8px; text-align:left;">Acciones</th>
      </tr>
      <?php foreach($attempts as $a): ?>
        <tr style="border-bottom:1px solid #eee;">
          <td style="padding:8px;">
            <?php
              $stmt = $db->prepare('SELECT name FROM users WHERE id = ?');
              $stmt->execute([$a['student_id']]);
              $student = $stmt->fetch(PDO::FETCH_ASSOC);
              echo htmlspecialchars($student['name'] ?? 'Desconocido');
            ?>
          </td>
          <td style="padding:8px;"><?=date('d/m/Y H:i', strtotime($a['attempt_date']))?></td>
          <td style="padding:8px; text-align:center;">
            <?=$a['score'] !== null ? number_format($a['score'], 1) : '-'?>
          </td>
          <td style="padding:8px;">
            <a href="grade_attempt.php?id=<?=$a['id']?>">Calificar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <p style="margin-top:16px;"><a href="my_exams.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
