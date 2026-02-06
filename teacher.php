<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{
  $db = get_db();
}catch(Exception $e){
  die('DB connect error: '.$e->getMessage());
}
$stmt = $db->prepare('SELECT * FROM courses WHERE uploaded_by = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user']['id']]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Función para obtener ícono por tipo
function getTypeIcon($type){
  $icons = [
    'material' => '📚',
    'guia' => '📖',
    'apunte' => '📝',
    'referencia' => '🔗',
    'otro' => '📄',
  ];
  return $icons[$type] ?? '📄';
}

// Función para detectar si es imagen
function isImage($filename){
  $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
  return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
}

// Función para obtener ícono por extensión
function getFileIcon($filename){
  $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
  $icons = [
    'pdf' => '📕',
    'doc' => '📘', 'docx' => '📘',
    'xls' => '📊', 'xlsx' => '📊',
    'ppt' => '🎯', 'pptx' => '🎯',
    'zip' => '📦', 'rar' => '📦',
    'txt' => '📄',
  ];
  return $icons[$ext] ?? '📄';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mis cursos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Mis cursos</h2>
  <?php if(empty($courses)): ?>
    <p>No has subido material aún.</p>
  <?php else: ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:16px;">
      <?php foreach($courses as $c): 
        $filesize = @filesize(__DIR__.'/uploads/'.$c['filename']);
        $filesizeK = $filesize ? round($filesize/1024, 1) : 0;
        $isImg = isImage($c['filename']);
        $colors = ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#f43f5e'];
        $color = $colors[array_key_last($courses) % count($colors)] ?? '#f59e0b';
      ?>
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; overflow:hidden;">
          <!-- Preview -->
          <div style="height:160px; background:linear-gradient(135deg, <?=$color?>, <?=$color?>dd); display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;">
            <?php if($isImg): ?>
              <img src="uploads/<?=rawurlencode($c['filename'])?>" alt="Preview" 
                   style="width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
              <div style="font-size:3em; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                <?=getFileIcon($c['filename'])?>
              </div>
            <?php endif; ?>
          </div>
          
          <div style="padding:14px;">
            <h3 style="margin:0 0 6px; font-size:1rem; color:#111;">
              <?=htmlspecialchars($c['title'])?>
            </h3>
            
            <p style="color:#6b7280; font-size:0.85rem; margin:0 0 8px;">
              <span style="background:#f3f4f6; padding:3px 8px; border-radius:4px; display:inline-block;">
                <?=getTypeIcon($c['type'])?> <?=htmlspecialchars($c['type'] ?? 'material')?>
              </span>
            </p>
            
            <?php if(!empty($c['description'])): ?>
              <p style="color:#555; font-size:0.9rem; margin:8px 0; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                <?=htmlspecialchars($c['description'])?>
              </p>
            <?php endif; ?>
            
            <div style="border-top:1px solid #e5e7eb; padding-top:10px; margin-top:10px; font-size:0.85rem; color:#6b7280;">
              <p style="margin:4px 0;">
                📅 <?=date('d/m/Y', strtotime($c['created_at']))?>
              </p>
              <p style="margin:4px 0;">
                📦 <?=$filesizeK?>KB
              </p>
            </div>
            
            <div style="margin-top:12px;">
              <a href="uploads/<?=rawurlencode($c['filename'])?>" 
                 download
                 style="display:inline-block; background:<?=$color?>; color:#fff; padding:6px 10px; border-radius:6px; text-decoration:none; font-size:0.9rem; font-weight:600;">
                ⬇️ Descargar
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <p><a href="dashboard.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
