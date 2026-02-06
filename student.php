<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student'){ header('Location: login.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Perfil Alumno</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Mi perfil</h2>
  <p>Nombre: <?=htmlspecialchars($_SESSION['user']['name'])?></p>
  <p>Email: <?=htmlspecialchars($_SESSION['user']['email'])?></p>
  <p><a href="view_course.php">Ver cursos</a> | <a href="dashboard.php">Panel</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
