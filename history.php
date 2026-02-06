<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = 'SELECT al.*, u.name as user_name, u.email as user_email FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id';
if($q !== ''){
    $sql .= ' WHERE al.action LIKE ? OR al.details LIKE ? OR u.name LIKE ? OR u.email LIKE ?';
    $params = ["%$q%","%$q%","%$q%","%$q%"];
}
$sql .= ' ORDER BY al.created_at DESC LIMIT 200';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Historial / Auditoría</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <h2>Historial de Acciones</h2>
  <form method="get" style="margin-bottom:12px;"><input name="q" placeholder="Buscar acción, usuario o detalle" value="<?=htmlspecialchars($q)?>"><button>Buscar</button></form>

  <?php if(empty($logs)): ?>
    <p>No hay entradas en el historial.</p>
  <?php else: ?>
    <table style="width:100%; border-collapse:collapse;">
      <tr style="background:#f3f4f6; font-weight:600;">
        <th style="padding:8px; text-align:left;">Fecha</th>
        <th style="padding:8px; text-align:left;">Acción</th>
        <th style="padding:8px; text-align:left;">Usuario</th>
        <th style="padding:8px; text-align:left;">Detalles</th>
      </tr>
      <?php foreach($logs as $l): ?>
        <tr style="border-bottom:1px solid #eee;">
          <td style="padding:8px;"><?=date('d/m/Y H:i', strtotime($l['created_at']))?></td>
          <td style="padding:8px;"><strong><?=htmlspecialchars($l['action'])?></strong></td>
          <td style="padding:8px;"><?=htmlspecialchars($l['user_name'] ?? $l['user_email'] ?? 'Sistema')?></td>
          <td style="padding:8px; font-family:monospace; font-size:0.9rem;"><?=htmlspecialchars($l['details'])?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <p style="margin-top:16px;"><a href="dashboard.php">Volver</a></p>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
