Mi Academia - instalación rápida

1) Coloca esta carpeta en `htdocs` de XAMPP (ej: `c:\xampp\htdocs\Excel`).
2) Edita `config.php` con tus credenciales MySQL (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
3) Ejecuta la inicialización MySQL desde el navegador:
   - http://localhost/Excel/init_mysql.php
   o por CLI desde la carpeta `Excel`:

```bash
php init_mysql.php
```

4) Abre `http://localhost/Excel/index.php` y crea una cuenta (profesor o alumno).
5) Como profesor, ve a "Subir" para añadir cursos/guías/exámenes.

Notas de seguridad:
- Evita subir archivos ejecutables o configura el servidor para no ejecutar archivos desde `uploads/`.
- Para producción usa HTTPS y credenciales seguras.
