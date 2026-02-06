<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$exam_id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT * FROM exams WHERE id = ? AND enabled = 1');
$stmt->execute([$exam_id]);
$exam = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$exam){ die('Examen no encontrado o no habilitado.'); }

$stmt = $db->prepare('SELECT * FROM exam_attempts WHERE exam_id = ? AND student_id = ?');
$stmt->execute([$exam_id, $_SESSION['user']['id']]);
if($stmt->fetch()){ die('Ya has completado este examen.'); }

$stmt = $db->prepare('SELECT * FROM exam_questions WHERE exam_id = ? ORDER BY question_order');
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $answers = $_POST['answers'] ?? [];
    $answers_json = json_encode($answers);

    $stmt = $db->prepare('INSERT INTO exam_attempts (exam_id,student_id,attempt_date,answers) VALUES (?,?,?,?)');
    $stmt->execute([$exam_id, $_SESSION['user']['id'], date('Y-m-d H:i:s'), $answers_json]);

    $attempt_id = $db->lastInsertId();

    // Registrar envío en auditoría
    try{
        $log = $db->prepare('INSERT INTO audit_logs (user_id, action, details) VALUES (?,?,?)');
        $log->execute([$_SESSION['user']['id'], 'submit_exam_attempt', json_encode(['exam_id'=>$exam_id,'attempt_id'=>$attempt_id])]);
    }catch(Exception $e){ /* ignore logging errors */ }

    // Enviar notificación al profesor
    try{
        require_once __DIR__ . '/send_mail.php';
        $stmt = $db->prepare('SELECT email FROM users WHERE id = ? AND role = "teacher"');
        $stmt->execute([$exam['created_by']]);
        $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
        if($teacher){
            $student = $_SESSION['user'];
            $subject = "Nuevo intento de examen: {$exam['title']}";
            $body = "<html><body>";
            $body .= "<h2>Nuevo intento de examen</h2>";
            $body .= "<p><strong>Examen:</strong> {$exam['title']}</p>";
            $body .= "<p><strong>Alumno:</strong> {$student['name']} ({$student['email']})</p>";
            $body .= "<p><strong>Fecha:</strong> " . date('d/m/Y H:i:s') . "</p>";
            $body .= "<p><a href='http://localhost/Excel/view_exam_attempts.php?id={$exam_id}'>Ver intentos y calificar</a></p>";
            $body .= "</body></html>";
            send_email($teacher['email'], $subject, $body, true);
        }
    }catch(Exception $e){ /* no bloquear por error de email */ }

    // Dejar pendiente la calificación para que el profesor la asigne manualmente
    header("Location: view_exam_result.php?attempt_id=$attempt_id"); exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Examen</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2><?=htmlspecialchars($exam['title'])?></h2>
  <?php if(!empty($exam['description'])) echo '<p>'.htmlspecialchars($exam['description']).'</p>'; ?>

  <form method="post">
    <?php foreach($questions as $i => $q): ?>
      <div style="background:#f9fafb; padding:12px; border-radius:8px; margin-bottom:14px;">
        <label><strong>Pregunta <?=($i+1)?>:</strong> <?=htmlspecialchars($q['question_text'])?></label>
        <textarea name="answers[<?=$q['id']?>]" placeholder="Tu respuesta..." style="margin-top:8px;"></textarea>
      </div>
    <?php endforeach; ?>

    <button>Enviar examen</button>
    <a class="btn-ghost" href="available_exams.php" style="display:inline-block; margin-left:8px;">Cancelar</a>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
