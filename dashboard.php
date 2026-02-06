<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
$user = $_SESSION['user'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Panel</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff; padding:24px; border-radius:12px; margin-bottom:28px;">
    <h2 style="margin:0 0 8px; font-size:1.8rem;">Bienvenido, <?=htmlspecialchars($user['name'])?></h2>
    <p style="margin:0; opacity:0.9;">
      <?php echo $user['role'] === 'teacher' ? '👨‍🏫 Rol: Profesor' : '👨‍🎓 Rol: Alumno'; ?>
    </p>
  </div>

  <?php if($user['role'] === 'teacher'): ?>
    <!-- PANEL PROFESOR -->
    <h3 style="margin-top:0; color:#111;">📚 Gestión de Cursos y Material</h3>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; margin-bottom:28px;">
      <a href="upload.php" style="background:#3b82f6; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">📤</div>
        <div>Subir Material</div>
      </a>
      <a href="teacher.php" style="background:#8b5cf6; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">📚</div>
        <div>Mis Cursos</div>
      </a>
      <a href="manage_courses.php" style="background:#10b981; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">⚙️</div>
        <div>Gestionar Cursos</div>
      </a>
    </div>

    <h3 style="margin-top:0; color:#111;">✅ Gestión de Exámenes</h3>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; margin-bottom:28px;">
      <a href="create_exam.php" style="background:#f59e0b; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">➕</div>
        <div>Crear Examen</div>
      </a>
      <a href="my_exams.php" style="background:#ec4899; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">📝</div>
        <div>Mis Exámenes</div>
      </a>
      <a href="list_students.php" style="background:#06b6d4; color:#fff; padding:18px; border-radius:10px; text-decoration:none; text-align:center; font-weight:600; transition:transform 0.2s;">
        <div style="font-size:2em; margin-bottom:6px;">👥</div>
        <div>Alumnos</div>
      </a>
    </div>

  <?php else: ?>
    <!-- PANEL ALUMNO -->
    <h3 style="margin-top:0; color:#111;">📚 Opciones Disponibles</h3>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px;">
      <a href="view_course.php" style="background:#3b82f6; color:#fff; padding:20px; border-radius:10px; text-decoration:none; transition:transform 0.2s;">
        <div style="font-size:2.2em; margin-bottom:8px;">📖</div>
        <div style="font-weight:600; margin-bottom:4px;">Cursos Disponibles</div>
        <div style="font-size:0.9rem; opacity:0.9;">Ver material de clase, guías y referencias</div>
      </a>

      <a href="available_exams.php" style="background:#f59e0b; color:#fff; padding:20px; border-radius:10px; text-decoration:none; transition:transform 0.2s;">
        <div style="font-size:2.2em; margin-bottom:8px;">🎯</div>
        <div style="font-weight:600; margin-bottom:4px;">Exámenes</div>
        <div style="font-size:0.9rem; opacity:0.9;">Realizar exámenes habilitados por profesores</div>
      </a>

      <a href="my_grades.php" style="background:#ec4899; color:#fff; padding:20px; border-radius:10px; text-decoration:none; transition:transform 0.2s;">
        <div style="font-size:2.2em; margin-bottom:8px;">📊</div>
        <div style="font-weight:600; margin-bottom:4px;">Mis Calificaciones</div>
        <div style="font-size:0.9rem; opacity:0.9;">Ver tu promedio y desempeño</div>
      </a>

      <a href="student.php" style="background:#06b6d4; color:#fff; padding:20px; border-radius:10px; text-decoration:none; transition:transform 0.2s;">
        <div style="font-size:2.2em; margin-bottom:8px;">👤</div>
        <div style="font-weight:600; margin-bottom:4px;">Mi Perfil</div>
        <div style="font-size:0.9rem; opacity:0.9;">Ver y gestionar tu información</div>
      </a>
    </div>
  <?php endif; ?>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>

