<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$student_id = $_GET['id'] ?? 0;
$stmt = $db->prepare('SELECT * FROM users WHERE id = ? AND role = "student"');
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$student){ header('Location: list_students.php'); exit; }

$error = $success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');

  if(!$name || !$email){
    $error = 'Nombre y email son requeridos.';
  } else {
    try {
      $stmt = $db->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
      $stmt->execute([$name, $email, $student_id]);
      $success = 'Alumno actualizado correctamente.';
      // Recargar datos
      $student = ['id' => $student_id, 'name' => $name, 'email' => $email, 'role' => 'student'];
    } catch(Exception $e){
      $error = 'Error al actualizar: ' . $e->getMessage();
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Editar alumno</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .form-group { margin-bottom:16px; }
    .form-group label { display:block; margin-bottom:4px; font-weight:600; color:#111; }
    .form-group input { width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px; font-size:1rem; }
    .form-group input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
    .alert { padding:12px; border-radius:6px; margin-bottom:16px; }
    .alert-error { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
    .alert-success { background:#dcfce7; color:#166534; border:1px solid #86efac; }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Editar alumno: <?=htmlspecialchars($student['name'])?></h2>

  <p><a href="list_students.php">← Volver a alumnos</a></p>

  <?php if($error): ?>
    <div class="alert alert-error"><?=htmlspecialchars($error)?></div>
  <?php endif; ?>
  
  <?php if($success): ?>
    <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
  <?php endif; ?>

  <form method="POST" style="max-width:400px;">
    <div class="form-group">
      <label>Nombre</label>
      <input type="text" name="name" value="<?=htmlspecialchars($student['name'])?>" required>
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="<?=htmlspecialchars($student['email'])?>" required>
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" style="flex:1; background:#3b82f6; color:#fff; padding:10px; border:none; border-radius:6px; cursor:pointer; font-weight:600;">
        Guardar cambios
      </button>
      <a href="list_students.php" style="flex:1; background:#6b7280; color:#fff; padding:10px; border-radius:6px; text-decoration:none; text-align:center; font-weight:600;">
        Cancelar
      </a>
    </div>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
