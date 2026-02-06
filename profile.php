<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$user = $_SESSION['user'];
$stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user['id']]);
$userdata = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$userdata){ die('Usuario no encontrado.'); }

// Contar datos según el rol
$stats = [];
if($user['role'] === 'teacher'){
    $stmt = $db->prepare('SELECT COUNT(*) FROM courses WHERE uploaded_by = ?');
    $stmt->execute([$user['id']]);
    $stats['courses'] = $stmt->fetchColumn();
    
    $stmt = $db->prepare('SELECT COUNT(*) FROM exams WHERE created_by = ?');
    $stmt->execute([$user['id']]);
    $stats['exams'] = $stmt->fetchColumn();
    
    $stmt = $db->prepare('SELECT COUNT(DISTINCT student_id) FROM grades WHERE assigned_by = ?');
    $stmt->execute([$user['id']]);
    $stats['graded_students'] = $stmt->fetchColumn();
}else{
    $stmt = $db->prepare('SELECT COUNT(DISTINCT course_id) FROM grades WHERE student_id = ?');
    $stmt->execute([$user['id']]);
    $stats['courses'] = $stmt->fetchColumn();
    
    $stmt = $db->prepare('SELECT COUNT(*) FROM exam_attempts WHERE student_id = ?');
    $stmt->execute([$user['id']]);
    $stats['exams_taken'] = $stmt->fetchColumn();
    
    $stmt = $db->prepare('SELECT COUNT(*) FROM grades WHERE student_id = ?');
    $stmt->execute([$user['id']]);
    $stats['grades_count'] = $stmt->fetchColumn();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mi Perfil</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .profile-container { max-width:600px; margin:0 auto; }
    .profile-header { background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff; padding:30px; border-radius:10px; margin-bottom:30px; }
    .profile-header h2 { margin:0 0 8px; font-size:1.8em; }
    .profile-header p { margin:4px 0; opacity:0.9; }
    .profile-field { background:#f9fafb; padding:16px; border-radius:8px; margin-bottom:12px; }
    .profile-field label { font-weight:600; color:#666; font-size:0.85em; text-transform:uppercase; display:block; margin-bottom:4px; }
    .profile-field value { font-size:1.1em; color:#111; display:block; }
    .stats-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:16px; margin:30px 0; }
    .stat-box { background:#f0fdf4; border:2px solid #10b981; border-radius:8px; padding:16px; text-align:center; }
    .stat-box .number { font-size:2em; font-weight:700; color:#10b981; }
    .stat-box .label { font-size:0.9em; color:#666; margin-top:4px; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <div class="profile-container">
    <div class="profile-header">
      <h2><?=htmlspecialchars($userdata['name'])?></h2>
      <p><?=$user['role'] === 'teacher' ? '👨‍🏫 Profesor' : '👤 Alumno'?></p>
      <p><?=htmlspecialchars($userdata['email'])?></p>
    </div>

    <div class="profile-field">
      <label>Nombre</label>
      <value><?=htmlspecialchars($userdata['name'])?></value>
    </div>

    <div class="profile-field">
      <label>Correo Electrónico</label>
      <value><?=htmlspecialchars($userdata['email'])?></value>
    </div>

    <div class="profile-field">
      <label>Rol</label>
      <value><?=$user['role'] === 'teacher' ? 'Profesor' : 'Alumno'?></value>
    </div>

    <h3 style="margin-top:30px; color:#111;">Estadísticas</h3>
    <div class="stats-grid">
      <?php if($user['role'] === 'teacher'): ?>
        <div class="stat-box">
          <div class="number"><?=$stats['courses']?></div>
          <div class="label">Cursos Creados</div>
        </div>
        <div class="stat-box">
          <div class="number"><?=$stats['exams']?></div>
          <div class="label">Exámenes</div>
        </div>
        <div class="stat-box">
          <div class="number"><?=$stats['graded_students']?></div>
          <div class="label">Alumnos Calificados</div>
        </div>
      <?php else: ?>
        <div class="stat-box">
          <div class="number"><?=$stats['courses']?></div>
          <div class="label">Cursos</div>
        </div>
        <div class="stat-box">
          <div class="number"><?=$stats['exams_taken']?></div>
          <div class="label">Exámenes Realizados</div>
        </div>
        <div class="stat-box">
          <div class="number"><?=$stats['grades_count']?></div>
          <div class="label">Calificaciones</div>
        </div>
      <?php endif; ?>
    </div>

    <div style="margin-top:30px; padding-top:20px; border-top:1px solid #e5e7eb;">
      <a href="dashboard.php" style="color:#3b82f6; text-decoration:none;">← Volver al Panel</a>
    </div>
  </div>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
