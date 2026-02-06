<?php
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Mi Academia - Plataforma Educativa Completa</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Hero Section Mejorada */
    .hero {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 80px 20px !important;
      text-align: center;
      border-radius: 0;
      margin-top: -20px;
      margin-left: -20px;
      margin-right: -20px;
      margin-bottom: 40px;
    }
    .hero h1 {
      font-size: 3rem;
      margin-bottom: 16px;
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    .hero > p {
      font-size: 1.2rem;
      opacity: 0.95;
      margin-bottom: 30px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    .hero-buttons {
      display: flex;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
    }
    .hero-buttons a {
      padding: 14px 32px !important;
      font-size: 1rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .hero-buttons .btn {
      background: white;
      color: #667eea !important;
    }
    .hero-buttons .btn:hover {
      background: #f0f9ff;
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .hero-buttons .btn-outline {
      background: rgba(255,255,255,0.2);
      color: white !important;
      border: 2px solid white;
    }
    .hero-buttons .btn-outline:hover {
      background: rgba(255,255,255,0.3);
      transform: translateY(-2px);
    }

    /* Features Grid */
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin: 60px 0;
    }
    .feature-card {
      background: white;
      padding: 32px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border-top: 4px solid #667eea;
      transition: all 0.3s;
      text-align: center;
    }
    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 32px rgba(102,126,234,0.2);
    }
    .feature-card .icon {
      font-size: 3rem;
      margin-bottom: 16px;
    }
    .feature-card h3 {
      margin-bottom: 12px;
      color: #111;
      font-size: 1.3rem;
    }
    .feature-card p {
      color: #666;
      line-height: 1.6;
    }

    /* Stats Section */
    .stats-section {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      padding: 60px 20px;
      border-radius: 12px;
      margin: 60px 0;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      max-width: 900px;
      margin: 0 auto;
    }
    .stat-item {
      text-align: center;
    }
    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: #667eea;
      margin-bottom: 8px;
    }
    .stat-label {
      color: #333;
      font-weight: 600;
      font-size: 0.95rem;
    }

    /* Benefits Section */
    .benefits-section {
      margin: 60px 0;
    }
    .benefits-section h2 {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 40px;
      color: #111;
    }
    .benefits-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }
    .benefit-item {
      background: #f9fafb;
      padding: 24px;
      border-radius: 10px;
      border-left: 4px solid #10b981;
      display: flex;
      gap: 16px;
      transition: all 0.3s;
    }
    .benefit-item:hover {
      background: #f0fdf4;
      box-shadow: 0 4px 12px rgba(16,185,129,0.15);
    }
    .benefit-icon {
      font-size: 2rem;
      flex-shrink: 0;
    }
    .benefit-content h4 {
      margin: 0 0 8px 0;
      color: #111;
      font-size: 1rem;
    }
    .benefit-content p {
      margin: 0;
      color: #666;
      font-size: 0.9rem;
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 60px 40px;
      border-radius: 12px;
      text-align: center;
      margin: 60px 0;
    }
    .cta-section h2 {
      font-size: 2rem;
      margin-bottom: 16px;
    }
    .cta-section p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      opacity: 0.95;
    }
    .cta-button {
      display: inline-block;
      background: white;
      color: #667eea !important;
      padding: 14px 36px !important;
      border-radius: 8px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s;
      font-size: 1rem;
    }
    .cta-button:hover {
      background: #f0f9ff;
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .hero h1 { font-size: 2rem; }
      .hero > p { font-size: 1rem; }
      .stats-grid { gap: 20px; }
      .stat-number { font-size: 2rem; }
    }
  </style>
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <h1>🎓 Bienvenido a Mi Academia</h1>
    <p>La plataforma educativa completa para profesores y alumnos. Gestiona cursos, exámenes y calificaciones en un solo lugar.</p>
    <div class="hero-buttons">
      <?php if(isset($_SESSION['user'])): ?>
        <a class="btn" href="dashboard.php">📊 Ir al Panel</a>
      <?php else: ?>
        <a class="btn" href="register.php">✍️ Registrarse Gratis</a>
        <a class="btn-outline" href="login.php">🔑 Iniciar Sesión</a>
      <?php endif; ?>
    </div>
  </section>

  <!-- Stats Section -->
  <div class="stats-section">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-number">100%</div>
        <div class="stat-label">Seguro & Confiable</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">24/7</div>
        <div class="stat-label">Disponible Siempre</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">∞</div>
        <div class="stat-label">Sin Límites</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">⚡</div>
        <div class="stat-label">Súper Rápido</div>
      </div>
    </div>
  </div>

  <!-- Features Section -->
  <section class="features-grid">
    <div class="feature-card">
      <div class="icon">📚</div>
      <h3>Gestión de Cursos</h3>
      <p>Crea y organiza tus cursos fácilmente. Sube material, guías y referencias en un solo lugar.</p>
    </div>
    <div class="feature-card">
      <div class="icon">✅</div>
      <h3>Sistema de Exámenes</h3>
      <p>Crea exámenes personalizados, califica automáticamente y realiza seguimiento del progreso.</p>
    </div>
    <div class="feature-card">
      <div class="icon">📊</div>
      <h3>Calificaciones Inteligentes</h3>
      <p>Visualiza promedio automático, estado de aprobación y reportes de desempeño por alumno.</p>
    </div>
    <div class="feature-card">
      <div class="icon">👥</div>
      <h3>Gestión de Alumnos</h3>
      <p>Administra estudiantes, asigna cursos y realiza seguimiento de su progreso académico.</p>
    </div>
    <div class="feature-card">
      <div class="icon">🔐</div>
      <h3>100% Seguro</h3>
      <p>Tus datos están protegidos con encriptación y validaciones de seguridad de nivel profesional.</p>
    </div>
    <div class="feature-card">
      <div class="icon">📱</div>
      <h3>Accesible en Cualquier Lugar</h3>
      <p>Plataforma responsive que funciona perfectamente en desktop, tablet y dispositivos móviles.</p>
    </div>
  </section>

  <!-- Benefits Section -->
  <section class="benefits-section">
    <h2>¿Por qué elegir Mi Academia?</h2>
    <div class="benefits-grid">
      <div class="benefit-item">
        <div class="benefit-icon">✨</div>
        <div class="benefit-content">
          <h4>Interfaz Intuitiva</h4>
          <p>Fácil de usar sin necesidad de capacitación compleja</p>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">⚡</div>
        <div class="benefit-content">
          <h4>Rápido y Eficiente</h4>
          <p>Carga instantánea y rendimiento óptimo siempre</p>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">💰</div>
        <div class="benefit-content">
          <h4>Completamente Gratis</h4>
          <p>Sin costos ocultos ni suscripciones obligatorias</p>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">📈</div>
        <div class="benefit-content">
          <h4>Reportes Detallados</h4>
          <p>Análisis completo del desempeño de alumnos</p>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">🚀</div>
        <div class="benefit-content">
          <h4>Siempre en Mejora</h4>
          <p>Nuevas características y actualizaciones constantemente</p>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">🤝</div>
        <div class="benefit-content">
          <h4>Soporte Dedicado</h4>
          <p>Equipo listo para ayudarte en cualquier momento</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <?php if(!isset($_SESSION['user'])): ?>
    <section class="cta-section">
      <h2>¿Listo para transformar tu educación?</h2>
      <p>Únete a miles de profesores que confían en Mi Academia</p>
      <a href="register.php" class="cta-button">Crear Cuenta Gratis Ahora</a>
    </section>
  <?php endif; ?>

  <!-- Features List -->
  <section style="margin: 60px 0;">
    <h2 style="text-align: center; margin-bottom: 40px; color: #111; font-size: 2rem;">Características Principales</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
      <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h4 style="color: #667eea; margin: 0 0 10px 0;">👨‍🏫 Para Profesores</h4>
        <ul style="margin: 0; padding-left: 20px; color: #666; font-size: 0.95rem;">
          <li>Subir y organizar cursos</li>
          <li>Crear exámenes personalizados</li>
          <li>Calificar automáticamente</li>
          <li>Gestionar alumnos</li>
          <li>Ver reportes detallados</li>
        </ul>
      </div>
      <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h4 style="color: #667eea; margin: 0 0 10px 0;">👨‍🎓 Para Alumnos</h4>
        <ul style="margin: 0; padding-left: 20px; color: #666; font-size: 0.95rem;">
          <li>Acceder a cursos disponibles</li>
          <li>Descargar material de clase</li>
          <li>Realizar exámenes</li>
          <li>Ver calificaciones</li>
          <li>Seguimiento de progreso</li>
        </ul>
      </div>
    </div>
  </section>

<?php include __DIR__.'/footer.php'; ?>
</body>
</html>
