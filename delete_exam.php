<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$exam_id = intval($_GET['exam_id'] ?? 0);
if($exam_id <= 0){ header('Location: my_exams.php'); exit; }

$stmt = $db->prepare('SELECT * FROM exams WHERE id = ? AND created_by = ?');
$stmt->execute([$exam_id, $_SESSION['user']['id']]);
$exam = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$exam){ header('Location: my_exams.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Borrar examen (cascada elimina exam_questions, exam_attempts, etc)
    $del = $db->prepare('DELETE FROM exams WHERE id = ? AND created_by = ?');
    $del->execute([$exam_id, $_SESSION['user']['id']]);

    // Registrar en auditoría
    try{
        require_once __DIR__ . '/send_mail.php';
        $log = $db->prepare('INSERT INTO audit_logs (user_id, action, details) VALUES (?,?,?)');
        $log->execute([$_SESSION['user']['id'], 'delete_exam', json_encode(['exam_id'=>$exam_id,'title'=>$exam['title']])]);
    }catch(Exception $e){ /* ignore */ }

    header('Location: my_exams.php?deleted=1');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Eliminar Examen</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Eliminar examen: <?=htmlspecialchars($exam['title'])?></h2>
  <p style="color:#666;">¿Estás seguro de que deseas eliminar este examen? Esta acción eliminará automáticamente las preguntas e intentos relacionados.</p>

  <form method="post" style="margin-top:20px;">
    <button style="background:#ef4444; color:#fff; padding:10px 14px; border-radius:6px; border:none; cursor:pointer; font-weight:600;">Sí, eliminar examen</button>
    <a href="my_exams.php" style="margin-left:12px;">Cancelar</a>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
