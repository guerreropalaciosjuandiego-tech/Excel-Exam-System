<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$stmt = $db->query('SELECT u.id, u.name, u.email, COUNT(g.id) as grades FROM users u LEFT JOIN grades g ON u.id = g.student_id WHERE u.role = "student" GROUP BY u.id ORDER BY u.name');
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Alumnos</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .students-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
    }
    .students-header h2 {
      margin: 0 0 8px 0;
      font-size: 1.8rem;
    }
    .students-header p {
      margin: 0;
      opacity: 0.95;
    }
    .students-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .students-table th {
      background: #f3f4f6;
      padding: 14px;
      text-align: left;
      font-weight: 600;
      border-bottom: 2px solid #e5e7eb;
      color: #111;
    }
    .students-table td {
      padding: 14px;
      border-bottom: 1px solid #e5e7eb;
      color: #333;
    }
    .students-table tr:hover {
      background: #f9fafb;
    }
    .students-table tr:last-child td {
      border-bottom: none;
    }
    .student-name {
      font-weight: 600;
      color: #111;
    }
    .student-email {
      color: #666;
      font-size: 0.95rem;
    }
    .badge {
      display: inline-block;
      background: #dbeafe;
      color: #1e40af;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 0.85rem;
      font-weight: 600;
    }
    .btn-action {
      display: inline-block;
      padding: 6px 14px;
      background: #3b82f6;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-action:hover {
      background: #2563eb;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59,130,246,0.3);
    }
    .no-students {
      background: #f0fdf4;
      border: 1px solid #86efac;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      color: #15803d;
    }
    .back-link {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #6b7280;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
    }
    .back-link:hover {
      background: #4b5563;
    }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <div class="students-header">
    <h2>👥 Gestión de Alumnos</h2>
    <p>Lista de todos los alumnos registrados en el sistema</p>
  </div>

  <?php if(empty($students)): ?>
    <div class="no-students">
      <h3 style="margin: 0 0 10px 0;">📭 No hay alumnos registrados</h3>
      <p style="margin: 0;">Los alumnos deben registrarse para aparecer en esta lista.</p>
    </div>
  <?php else: ?>
    <table class="students-table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Email</th>
          <th>Calificaciones</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td class="student-name"><?=htmlspecialchars($s['name'])?></td>
            <td class="student-email"><?=htmlspecialchars($s['email'])?></td>
            <td>
              <span class="badge"><?=$s['grades'] ?? 0?> calificaciones</span>
            </td>
            <td>
              <a href="grade_student.php?student_id=<?=$s['id']?>" class="btn-action">📊 Calificar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <a href="dashboard.php" class="back-link">← Volver al Panel</a>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
