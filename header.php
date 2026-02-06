<?php
// Include this after session_start()
?>
<header class="site-header">
  <div class="wrap">
    <div class="brand"><a href="index.php">Mi Academia</a></div>
    <nav class="main-nav">
      <a href="index.php">Inicio</a>
      <a href="view_course.php">Cursos</a>
      <?php if(!empty($_SESSION['user'])): ?>
        <?php if($_SESSION['user']['role'] === 'teacher'): ?>
          <a href="upload.php">Subir</a>
          <a href="teacher.php">Mis cursos</a>
          <a href="manage_courses.php">Gestionar</a>
        <?php endif; ?>
        <a href="profile.php">👤 Mi Perfil</a>
        <span class="nav-spacer"></span>
        <span class="nav-user">Hola, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
        <a class="btn-ghost" href="logout.php">Salir</a>
      <?php else: ?>
        <span class="nav-spacer"></span>
        <a class="btn" href="login.php">Iniciar</a>
        <a class="btn-outline" href="register.php">Registrarse</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="site-main">
  <div class="container">
<!-- main open -->
