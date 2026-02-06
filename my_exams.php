<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$stmt = $db->prepare('SELECT * FROM exams WHERE created_by = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user']['id']]);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mis exámenes</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .exams-header {
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
    }
    .exams-header h2 {
      margin: 0 0 8px 0;
      font-size: 1.8rem;
    }
    .exams-header p {
      margin: 0;
      opacity: 0.95;
    }
    .exams-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 20px;
      margin: 20px 0;
    }
    .exam-card {
      background: white;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border-top: 4px solid #f59e0b;
      transition: all 0.3s;
    }
    .exam-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(245,158,11,0.2);
    }
    .exam-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #111;
      margin: 0 0 12px 0;
    }
    .exam-meta {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 16px;
    }
    .exam-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #f3f4f6;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 600;
      color: #333;
    }
    .exam-badge.enabled {
      background: #dcfce7;
      color: #15803d;
    }
    .exam-badge.disabled {
      background: #fee2e2;
      color: #991b1b;
    }
    .exam-badge.attempts {
      background: #dbeafe;
      color: #1e40af;
    }
    .exam-actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-top: 16px;
    }
    .exam-action-btn {
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all 0.3s;
      flex: 1;
      min-width: 120px;
      text-align: center;
    }
    .exam-action-btn.primary {
      background: #3b82f6;
      color: white;
    }
    .exam-action-btn.primary:hover {
      background: #2563eb;
      transform: translateY(-2px);
    }
    .exam-action-btn.secondary {
      background: #e5e7eb;
      color: #333;
    }
    .exam-action-btn.secondary:hover {
      background: #d1d5db;
    }
    .exam-action-btn.danger {
      background: #ef4444;
      color: white;
    }
    .exam-action-btn.danger:hover {
      background: #dc2626;
    }
    .no-exams {
      background: #fef3c7;
      border: 2px solid #f59e0b;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      color: #92400e;
    }
    .create-btn {
      display: inline-block;
      background: #f59e0b;
      color: white;
      padding: 12px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 700;
      transition: all 0.3s;
      margin-bottom: 20px;
    }
    .create-btn:hover {
      background: #d97706;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(245,158,11,0.3);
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

  <div class="exams-header">
    <h2>📝 Mis Exámenes</h2>
    <p>Gestiona, edita y monitorea tus exámenes (representan el 25% de la calificación final)</p>
  </div>

  <a href="create_exam.php" class="create-btn">➕ Crear Nuevo Examen</a>

  <?php if(empty($exams)): ?>
    <div class="no-exams">
      <h3 style="margin: 0 0 10px 0;">📭 No has creado exámenes aún</h3>
      <p style="margin: 0;">Los exámenes son fundamentales para evaluar a tus alumnos.</p>
    </div>
  <?php else: ?>
    <div class="exams-grid">
      <?php foreach($exams as $e): ?>
        <div class="exam-card">
          <h3 class="exam-title"><?=htmlspecialchars($e['title'])?></h3>
          
          <div class="exam-meta">
            <?php
              $stmt = $db->prepare('SELECT COUNT(*) FROM exam_attempts WHERE exam_id = ?');
              $stmt->execute([$e['id']]);
              $attempts = $stmt->fetchColumn();
            ?>
            <span class="exam-badge attempts">
              📊 <?=$attempts?> intento<?=$attempts != 1 ? 's' : ''?>
            </span>
            <span class="exam-badge <?=$e['enabled'] ? 'enabled' : 'disabled'?>">
              <?=$e['enabled'] ? '✓ Habilitado' : '✗ Deshabilitado'?>
            </span>
          </div>

          <?php if(!empty($e['description'])): ?>
            <p style="color: #666; font-size: 0.95rem; margin: 0 0 16px 0;">
              <?=htmlspecialchars(substr($e['description'], 0, 100))?>
              <?php if(strlen($e['description']) > 100): ?>...<?php endif; ?>
            </p>
          <?php endif; ?>

          <div class="exam-actions">
            <a href="view_exam_attempts.php?id=<?=$e['id']?>" class="exam-action-btn primary">
              📄 Ver respuestas
            </a>
            <a href="edit_exam.php?id=<?=$e['id']?>" class="exam-action-btn secondary">
              ✏️ Editar
            </a>
            <a href="toggle_exam.php?id=<?=$e['id']?>&enable=<?=$e['enabled'] ? 0 : 1?>" class="exam-action-btn secondary">
              <?=$e['enabled'] ? '🔒 Deshabilitar' : '🔓 Habilitar'?>
            </a>
            <a href="delete_exam.php?exam_id=<?=$e['id']?>" class="exam-action-btn secondary" style="background:#ef4444;">
              🗑️ Eliminar
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <a href="dashboard.php" class="back-link">← Volver al Panel</a>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
