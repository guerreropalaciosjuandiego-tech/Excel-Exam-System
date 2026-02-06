<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher'){ header('Location: login.php'); exit; }
require_once __DIR__ . '/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB connect error: '.$e->getMessage()); }

$exam_id = intval($_GET['id'] ?? 0);
$enable = intval($_GET['enable'] ?? 0);

$stmt = $db->prepare('UPDATE exams SET enabled = ? WHERE id = ? AND created_by = ?');
$stmt->execute([$enable, $exam_id, $_SESSION['user']['id']]);

header('Location: my_exams.php'); exit;
