<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$course_id = $_GET['course_id'] ?? $_POST['course_id'] ?? 0;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $cid = intval($_POST['course_id'] ?? 0);
    
    if(!$title){ $error = 'El título es requerido.'; }
    elseif(!$cid){ $error = 'Debe seleccionar un curso.'; }
    else{
        // Validar que el curso pertenezca al usuario
        $stmt = $db->prepare('SELECT id FROM courses WHERE id = ? AND uploaded_by = ?');
        $stmt->execute([$cid, $_SESSION['user']['id']]);
        if(!$stmt->fetch()){
            $error = 'Curso no válido.';
        } else {
            $stmt = $db->prepare('INSERT INTO exams (course_id,title,description,created_by,created_at) VALUES (?,?,?,?,?)');
            $stmt->execute([$cid, $title, $desc, $_SESSION['user']['id'], date('Y-m-d H:i:s')]);
            $exam_id = $db->lastInsertId();
            
            // Agregar preguntas
            $questions = $_POST['questions'] ?? [];
            foreach($questions as $i => $q){
                if(!empty(trim($q))){
                    $stmt = $db->prepare('INSERT INTO exam_questions (exam_id,question_text,question_order) VALUES (?,?,?)');
                    $stmt->execute([$exam_id, trim($q), $i]);
                }
            }
            $success = 'Examen creado correctamente.';
        }
    }
}

// Obtener cursos del usuario
$stmt = $db->prepare('SELECT id, title FROM courses WHERE uploaded_by = ? ORDER BY title');
$stmt->execute([$_SESSION['user']['id']]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Crear examen</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Crear examen</h2>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <?php if(!empty($success)) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>

  <form method="post">
    <label>Curso *</label>
    <select name="course_id" required>
      <option value="">-- Seleccionar curso --</option>
      <?php foreach($courses as $c): ?>
        <option value="<?=$c['id']?>" <?=$course_id == $c['id'] ? 'selected' : ''?>>
          <?=htmlspecialchars($c['title'])?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Título</label>
    <input name="title" required>

    <label>Descripción</label>
    <textarea name="description"></textarea>

    <label style="font-weight:700;">Preguntas (mínimo 1)</label>
    <div id="questions">
      <div style="margin:12px 0;"><textarea name="questions[]" placeholder="Pregunta 1"></textarea></div>
    </div>
    <button type="button" onclick="addQuestion()">+ Agregar pregunta</button>

    <div style="margin-top:16px;">
      <button>Crear examen</button>
      <a class="btn-ghost" href="dashboard.php" style="display:inline-block; margin-left:8px;">Cancelar</a>
    </div>
  </form>

<?php include __DIR__.'/footer.php'; ?>
<script>
function addQuestion(){
    var div = document.getElementById('questions');
    var count = div.children.length;
    var html = '<div style="margin:12px 0;"><textarea name="questions[]" placeholder="Pregunta '+(count+1)+'"></textarea></div>';
    div.insertAdjacentHTML('beforeend', html);
}
</script>
</body>
</html>
