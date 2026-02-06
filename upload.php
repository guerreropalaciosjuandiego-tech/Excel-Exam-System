<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){
  header('Location: login.php'); exit;
}
require_once __DIR__ . '/config.php';
try{
  $db = get_db();
}catch(Exception $e){
  die('DB connect error: '.$e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $type = $_POST['type'] ?? 'material';
    if(!$title || empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK){
        $error = 'Completa el título y selecciona un archivo.';
    }else{
        $tmp = $_FILES['file']['tmp_name'];
        $name = basename($_FILES['file']['name']);
        $target = __DIR__ . '/uploads/' . time() . '_' . preg_replace('/[^A-Za-z0-9._-]/','_', $name);
        if(move_uploaded_file($tmp, $target)){
            $stmt = $db->prepare('INSERT INTO courses (title,description,filename,uploaded_by,type,created_at) VALUES (?,?,?,?,?,?)');
            $stmt->execute([$title,$desc,basename($target),$_SESSION['user']['id'],$type,date('Y-m-d H:i:s')]);
            $success = 'Contenido subido correctamente.';
        }else{
            $error = 'Error al mover el archivo.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Subir</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Subir contenido</h2>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <?php if(!empty($success)) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Título</label>
    <input name="title" required>

    <label>Descripción</label>
    <textarea name="description"></textarea>

    <label>Tipo de contenido</label>
    <select name="type" required>
      <option value="material">Material de clase</option>
      <option value="guia">Guía</option>
      <option value="apunte">Apunte</option>
      <option value="referencia">Referencia</option>
      <option value="otro">Otro</option>
    </select>

    <label>Archivo</label>
    <input type="file" name="file" required>

    <button>Subir</button>
    <a class="btn-ghost" href="dashboard.php" style="display:inline-block; margin-left:8px;">Cancelar</a>
  </form>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
