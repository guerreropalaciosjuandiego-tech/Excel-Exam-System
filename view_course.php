<?php
require_once __DIR__ . '/config.php';
try{
  $db = get_db();
}catch(Exception $e){
  die('DB connect error: '.$e->getMessage());
}
$stmt = $db->query('SELECT c.*, u.name AS teacher FROM courses c LEFT JOIN users u ON c.uploaded_by = u.id ORDER BY c.created_at DESC');
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Función para obtener ícono y clase por tipo
function getTypeInfo($type){
  $types = [
    'material' => ['icon' => '📚', 'color' => '#3b82f6', 'label' => 'Material'],
    'guia' => ['icon' => '📖', 'color' => '#8b5cf6', 'label' => 'Guía'],
    'apunte' => ['icon' => '📝', 'color' => '#06b6d4', 'label' => 'Apunte'],
    'referencia' => ['icon' => '🔗', 'color' => '#10b981', 'label' => 'Referencia'],
    'otro' => ['icon' => '📄', 'color' => '#6b7280', 'label' => 'Otro'],
  ];
  return $types[$type] ?? $types['otro'];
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
    'video' => '🎬', 'mp4' => '🎬', 'avi' => '🎬', 'mkv' => '🎬',
  ];
  return $icons[$ext] ?? '📄';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cursos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Cursos y material</h2>
  <?php if(empty($courses)): ?>
    <p>No hay cursos publicados todavía.</p>
  <?php else: ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:16px;">
      <?php foreach($courses as $c): 
        $info = getTypeInfo($c['type']);
        $filesize = @filesize(__DIR__.'/uploads/'.$c['filename']);
        $filesizeK = $filesize ? round($filesize/1024, 1) : 0;
        $isImg = isImage($c['filename']);
      ?>
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; overflow:hidden; transition:all 0.3s;">
          <!-- Preview -->
          <div style="height:160px; background:linear-gradient(135deg, <?=$info['color']?>, <?=$info['color']?>dd); display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;">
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
            <h3 style="margin:0 0 6px; font-size:1rem; line-height:1.3; color:#111;">
              <?=htmlspecialchars($c['title'])?>
            </h3>
            
            <p style="color:#6b7280; font-size:0.85rem; margin:0 0 8px;">
              <span style="background:#f3f4f6; padding:3px 8px; border-radius:4px; display:inline-block;">
                <?=$info['label']?>
              </span>
            </p>
            
            <?php if(!empty($c['description'])): ?>
              <p style="color:#555; font-size:0.9rem; margin:8px 0; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                <?=htmlspecialchars($c['description'])?>
              </p>
            <?php endif; ?>
            
            <div style="border-top:1px solid #e5e7eb; padding-top:10px; margin-top:10px; font-size:0.85rem; color:#6b7280;">
              <p style="margin:4px 0;">
                👤 <strong><?=htmlspecialchars($c['teacher'] ?? 'Desconocido')?></strong>
              </p>
              <p style="margin:4px 0;">
                📅 <?=date('d/m/Y', strtotime($c['created_at']))?>
              </p>
              <p style="margin:4px 0;">
                📦 <?=$filesizeK?>KB
              </p>
            </div>
            
            <a href="uploads/<?=rawurlencode($c['filename'])?>" 
               download
               style="display:inline-block; background:<?=$info['color']?>; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none; margin-top:10px; font-weight:600; font-size:0.9rem;">
              ⬇️ Descargar
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <p><a href="index.php">Inicio</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
