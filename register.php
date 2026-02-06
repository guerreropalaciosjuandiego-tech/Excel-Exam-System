<?php
session_start();
require_once __DIR__ . '/config.php';
try{
  $db = get_db();
}catch(Exception $e){
  die('DB connect error: '.$e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'student'; // Solo se permite registro como alumno

    if($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $password){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
        try{
            $stmt->execute([$name,$email,$hash,$role]);
            header('Location: login.php'); exit;
        }catch(Exception $e){
            $error = 'El email ya está registrado.';
        }
    }else{
        $error = 'Rellena todos los campos con datos válidos.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registrarse</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Registrarse</h2>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post">
    <label>Nombre</label>
    <input name="name" required>

    <label>Email</label>
    <input name="email" type="email" required>

    <label>Contraseña</label>
    <input name="password" type="password" required>

    <p style="color: var(--muted); font-size: 0.9rem;">Te registrarás como alumno. Los profesores son asignados por el administrador.</p>

    <button>Crear cuenta</button>
  </form>

  <p><a href="index.php">Inicio</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
