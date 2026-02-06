<?php
session_start();
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$attempt_id = intval($_GET['attempt_id'] ?? 0);
$stmt = $db->prepare('SELECT ea.*, e.title, u.id AS student_id FROM exam_attempts ea
  JOIN exams e ON ea.exam_id = e.id
  JOIN users u ON ea.student_id = u.id
  WHERE ea.id = ?');
$stmt->execute([$attempt_id]);
$attempt = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$attempt){ die('Intento no encontrado.'); }

// Verificar permiso (debe ser el alumno o profesor que creó el examen)
if(isset($_SESSION['user'])){
    if($_SESSION['user']['role'] === 'student' && $_SESSION['user']['id'] != $attempt['student_id']){ die('No autorizado.'); }
    if($_SESSION['user']['role'] === 'teacher'){
        $stmt = $db->prepare('SELECT created_by FROM exams WHERE id = ?');
        $stmt->execute([$attempt['exam_id']]);
        $exam = $stmt->fetch(PDO::FETCH_ASSOC);
        if($exam['created_by'] != $_SESSION['user']['id']){ die('No autorizado.'); }
    }
}

$stmt = $db->prepare('SELECT * FROM exam_questions WHERE exam_id = ? ORDER BY question_order');
$stmt->execute([$attempt['exam_id']]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$answers = json_decode($attempt['answers'], true) ?? [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Resultado del examen</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <div style="max-width:900px; margin:0 auto;">
    <!-- Encabezado del examen -->
    <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff; padding:40px; border-radius:10px; margin-bottom:30px;">
      <h1 style="margin:0 0 8px; font-size:2em;"><?=htmlspecialchars($attempt['title'])?></h1>
      <p style="margin:0; opacity:0.9;">Realizado: <?=date('d/m/Y H:i', strtotime($attempt['attempt_date']))?></p>
    </div>

    <!-- Card de estado/calificación -->
    <div style="background:#fff; border:2px solid #e5e7eb; border-radius:10px; padding:30px; margin-bottom:30px;">
      <h3 style="margin:0 0 20px; color:#111;">Estado del examen</h3>
      
      <?php if($attempt['score'] !== null): ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
          <div style="background:linear-gradient(135deg, <?=$attempt['score'] >= 3.0 ? '#10b981' : '#ef4444'?> 0%, <?=$attempt['score'] >= 3.0 ? '#059669' : '#dc2626'?> 100%); color:#fff; padding:24px; border-radius:10px; text-align:center;">
            <p style="margin:0 0 8px; opacity:0.9; font-size:0.9em; text-transform:uppercase;">Calificación</p>
            <p style="margin:0; font-size:2.5em; font-weight:700;"><?=number_format($attempt['score'], 1)?></p>
            <p style="margin:8px 0 0; font-size:0.95em; opacity:0.95;">/5.0</p>
          </div>
          
          <div style="background:linear-gradient(135deg, <?=$attempt['score'] >= 3.0 ? '#3b82f6' : '#f59e0b'?> 0%, <?=$attempt['score'] >= 3.0 ? '#1d4ed8' : '#d97706'?> 100%); color:#fff; padding:24px; border-radius:10px; text-align:center;">
            <p style="margin:0 0 8px; opacity:0.9; font-size:0.9em; text-transform:uppercase;">Resultado</p>
            <p style="margin:0; font-size:1.8em; font-weight:700;">
              <?=$attempt['score'] >= 3.0 ? '✓ APROBADO' : '✗ REPROBADO'?>
            </p>
            <?php if(!empty($attempt['auto_graded'])): ?>
              <p style="margin:8px 0 0; font-size:0.85em; opacity:0.95; background:rgba(0,0,0,0.2); padding:4px 8px; border-radius:4px; display:inline-block;">Auto-calificado</p>
            <?php endif; ?>
          </div>
        </div>
      <?php else: ?>
        <div style="background:#fef3c7; border:2px solid #f59e0b; border-radius:8px; padding:20px; text-align:center;">
          <p style="margin:0; color:#92400e; font-size:1.1em;">
            <span style="font-size:1.5em;">⏳</span> Pendiente de calificación
          </p>
          <p style="margin:8px 0 0; color:#78350f; font-size:0.9em;">El profesor aún no ha calificado tu examen. Recibirás una notificación cuando esté listo.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Sección de respuestas -->
    <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:30px;">
      <h3 style="margin:0 0 20px; color:#111;">Tu respuestas</h3>
      <div style="display:grid; grid-template-columns:1fr; gap:16px;">
        <?php foreach($questions as $i => $q): ?>
          <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:20px; transition:all 0.2s;">
            <div style="display:flex; align-items:flex-start; margin-bottom:12px;">
              <span style="background:#667eea; color:#fff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:600; margin-right:12px; flex-shrink:0;"><?=($i+1)?></span>
              <h4 style="margin:0; color:#111; flex:1;"><?=htmlspecialchars($q['question_text'])?></h4>
            </div>
            <div style="background:#fff; padding:16px; border-left:4px solid #667eea; border-radius:4px; margin-top:12px;">
              <p style="margin:0; color:#333; line-height:1.6;">
                <?=htmlspecialchars($answers[$q['id']] ?? '(Sin respuesta)')?>
              </p>
            </div>
            <?php if(!empty($q['answer_text'])): ?>
              <div style="background:#f0fdf4; padding:12px; border-radius:4px; margin-top:8px; border-left:4px solid #10b981;">
                <p style="margin:0; font-size:0.85em; color:#78350f;"><strong>Respuesta de referencia:</strong> <?=htmlspecialchars($q['answer_text'])?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
