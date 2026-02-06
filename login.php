<?php
session_start();
require_once __DIR__ . '/config.php';
try{
  $db = get_db();
}catch(Exception $e){
  die('DB connect error: '.$e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password_hash'])){
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        header('Location: dashboard.php'); exit;
    }else{
        $error = 'Credenciales inválidas.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Iniciar sesión</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Iniciar sesión</h2>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post">
    <label>Email</label>
    <input name="email" type="email" required>

    <label>Contraseña</label>
    <input name="password" type="password" required>

    <button>Entrar</button>
  </form>

  <p><a href="register.php">Crear cuenta</a> | <a href="index.php">Inicio</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
