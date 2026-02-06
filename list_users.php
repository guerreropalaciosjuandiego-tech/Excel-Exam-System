<?php
require __DIR__.'/config.php';
try{ $db = get_db(); }catch(Exception $e){ die('DB: '.$e->getMessage()); }
$stmt = $db->query('SELECT id,name,email,role FROM users');
while($u = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo $u['id'].' | '.$u['name'].' | '.$u['email'].' | '.$u['role'].PHP_EOL;
}
?>