<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$stmt = $db->query('SELECT * FROM exams WHERE enabled = 1 ORDER BY created_at DESC');
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Exámenes disponibles</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2 style="color:#111; margin-bottom:30px; font-size:2em;">Exámenes disponibles</h2>

  <?php if(empty($exams)): ?>
    <div style="background:#f0fdf4; border:2px solid #10b981; border-radius:8px; padding:40px; text-align:center;">
      <p style="color:#666; font-size:1.1em;">No hay exámenes disponibles en este momento.</p>
    </div>
  <?php else: ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:24px;">
      <?php foreach($exams as $e): ?>
        <?php
          $stmt = $db->prepare('SELECT id FROM exam_attempts WHERE exam_id = ? AND student_id = ?');
          $stmt->execute([$e['id'], $_SESSION['user']['id']]);
          $done = $stmt->fetch();
        ?>
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.08); transition:all 0.3s ease;">
          <div style="display:flex; align-items:center; margin-bottom:12px;">
            <span style="font-size:1.5em; margin-right:8px;">📝</span>
            <h3 style="margin:0; color:#111; flex:1; font-size:1.1em;"><?=htmlspecialchars($e['title'])?></h3>
            <?php if($done): ?>
              <span style="background:#10b981; color:#fff; padding:4px 12px; border-radius:20px; font-size:0.8em; font-weight:600;">✓ Completado</span>
            <?php endif; ?>
          </div>
          <p style="color:#666; font-size:0.95rem; margin:0 0 16px; line-height:1.5;">
            <?=htmlspecialchars(substr($e['description'] ?? 'Sin descripción', 0, 120)).(strlen($e['description'] ?? '') > 120 ? '...' : '')?>
          </p>
          <div style="background:#f3f4f6; padding:12px; border-radius:6px; margin-bottom:16px; font-size:0.9em;">
            <p style="margin:0; color:#666;">
              📅 <?=date('d/m/Y', strtotime($e['created_at'] ?? 'now'))?>
            </p>
          </div>
          <div style="display:grid; grid-template-columns:1fr; gap:8px;">
            <?php if($done): ?>
              <a href="view_exam_result.php?attempt_id=<?=$done['id']?>" style="background:#3b82f6; color:#fff; padding:10px; border-radius:6px; text-decoration:none; text-align:center; font-weight:600; transition:background 0.2s;">Ver resultado</a>
            <?php else: ?>
              <a href="take_exam.php?id=<?=$e['id']?>" style="background:#10b981; color:#fff; padding:10px; border-radius:6px; text-decoration:none; text-align:center; font-weight:600; transition:background 0.2s;">Hacer examen</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <p style="margin-top:16px;"><a href="dashboard.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
