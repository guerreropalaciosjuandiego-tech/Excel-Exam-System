<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$attempt_id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT ea.*, e.title, u.name FROM exam_attempts ea
  JOIN exams e ON ea.exam_id = e.id
  JOIN users u ON ea.student_id = u.id
  WHERE ea.id = ?');
$stmt->execute([$attempt_id]);
$attempt = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$attempt){ die('Intento no encontrado.'); }

$stmt = $db->prepare('SELECT e.id AS exam_id FROM exams e WHERE id = ? AND created_by = ?');
$stmt->execute([$attempt['exam_id'], $_SESSION['user']['id']]);
if(!$stmt->fetch()){ die('No autorizado.'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $grade = floatval($_POST['grade'] ?? 0);
    if($grade < 0 || $grade > 5){ $error = 'La calificación debe ser entre 0 y 5 (Colombia).'; }
    else{
    // Actualizar score y marcar como calificado manualmente
    $stmt = $db->prepare('UPDATE exam_attempts SET score = ?, auto_graded = 0 WHERE id = ?');
    $stmt->execute([$grade, $attempt_id]);

    // Insertar o actualizar registro en grades (upsert por student+exam)
    $chk = $db->prepare('SELECT id FROM grades WHERE student_id = ? AND exam_id = ? LIMIT 1');
    $chk->execute([$attempt['student_id'], $attempt['exam_id']]);
    $existing = $chk->fetchColumn();
    if($existing){
      $up = $db->prepare('UPDATE grades SET grade = ?, notes = ?, assigned_by = ?, assigned_date = ? WHERE id = ?');
      $up->execute([$grade, $_POST['notes'] ?? '', $_SESSION['user']['id'], date('Y-m-d H:i:s'), $existing]);
    }else{
      $ins = $db->prepare('INSERT INTO grades (student_id,exam_id,grade,notes,assigned_by,assigned_date) VALUES (?,?,?,?,?,?)');
      $ins->execute([$attempt['student_id'], $attempt['exam_id'], $grade, $_POST['notes'] ?? '', $_SESSION['user']['id'], date('Y-m-d H:i:s')]);
    }

    // Registrar auditoría de calificación manual
    try{
      $log = $db->prepare('INSERT INTO audit_logs (user_id, action, details) VALUES (?,?,?)');
      $log->execute([$_SESSION['user']['id'], 'manual_grade_attempt', json_encode(['attempt_id'=>$attempt_id,'exam_id'=>$attempt['exam_id'],'student_id'=>$attempt['student_id'],'grade'=>$grade])]);
    }catch(Exception $e){ /* ignore logging errors */ }

    // Enviar notificación al alumno
    try{
      require_once __DIR__ . '/send_mail.php';
      $stmt_s = $db->prepare('SELECT email FROM users WHERE id = ?');
      $stmt_s->execute([$attempt['student_id']]);
      $student = $stmt_s->fetch(PDO::FETCH_ASSOC);
      if($student){
        $status_badge = $grade >= 3.0 ? '<span style="color:green;">✓ APROBADO</span>' : '<span style="color:red;">✗ REPROBADO</span>';
        $subject = "Tu examen ha sido calificado: {$attempt['title']}";
        $body = "<html><body>";
        $body .= "<h2>Tu examen ha sido calificado</h2>";
        $body .= "<p><strong>Examen:</strong> {$attempt['title']}</p>";
        $body .= "<p><strong>Calificación:</strong> <strong style='font-size:1.2em;'>{$grade}/5.0</strong></p>";
        $body .= "<p><strong>Resultado:</strong> {$status_badge}</p>";
        if(!empty($_POST['notes'])){
          $body .= "<p><strong>Notas del profesor:</strong> " . htmlspecialchars($_POST['notes']) . "</p>";
        }
        $body .= "<p><a href='http://localhost/Excel/view_exam_result.php?attempt_id={$attempt_id}'>Ver tu resultado</a></p>";
        $body .= "</body></html>";
        send_email($student['email'], $subject, $body, true);
      }
    }catch(Exception $e){ /* no bloquear por error de email */ }

    $success = 'Calificación registrada.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Calificar intento</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Calificar: <?=htmlspecialchars($attempt['title'])?></h2>
  <p>Alumno: <?=htmlspecialchars($attempt['name'])?></p>

  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <?php if(!empty($success)) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>

  <form method="post">
    <label>Calificación (0 - 5, Colombia)</label>
    <input type="number" name="grade" step="0.1" min="0" max="5" value="<?=$attempt['score'] ?? ''?>" required>

    <label>Notas adicionales</label>
    <textarea name="notes"></textarea>

    <button>Guardar calificación</button>
  </form>

  <p><a href="view_exam_attempts.php?id=<?=$attempt['exam_id']?>">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
