# 📚 Sistema de Gestión de Cursos - Actualización

## ✅ Nuevas Funcionalidades

Se han agregado las siguientes características para gestión de cursos:

### 1. **Gestionar Cursos** (`manage_courses.php`)
- Vista general de todos los cursos creados por el profesor
- Muestra cantidad de exámenes y alumnos con calificaciones
- Acceso rápido a alumnos y exámenes de cada curso

### 2. **Alumnos por Curso** (`course_students.php`)
- Lista todos los alumnos registrados en el sistema
- Muestra calificaciones y promedio por alumno
- **CRUD para alumnos:**
  - Ver calificaciones en curso específico
  - Editar información del alumno
  - Eliminar alumno

### 3. **Exámenes por Curso** (`course_exams.php`)
- Lista todos los exámenes asociados a un curso
- Muestra estado (habilitado/deshabilitado)
- Ver respuestas de estudiantes
- Editar y habilitar/deshabilitar exámenes

### 4. **Calificaciones del Alumno** (`course_student_grades.php`)
- Ver todas las calificaciones de un alumno en un curso
- Muestra promedio del curso
- Estado de aprobado/reprobado

### 5. **Editar Alumno** (`edit_student.php`)
- Editar nombre y email del alumno
- Cambios se aplican globalmente

### 6. **Eliminar Alumno** (`delete_student.php`)
- Eliminar alumno y todos sus datos relacionados
- Elimina calificaciones e intentos de examen
- Requiere confirmación

## 🚀 Pasos para Implementar

### Paso 1: Ejecutar Migraciones (SI AÚN NO LO HA HECHO)

Si acababa de crear la base de datos con `init_mysql.php`, la migración ya está lista.

Si su base de datos existente no tiene `course_id` en la tabla `exams`, ejecute:

```
http://localhost/Excel/migrate2.php
```

### Paso 2: Actualizar Dashboard

El dashboard de profesores ahora incluye un botón "Gestionar Cursos" para acceder a todas estas funciones.

## 📊 Flujo de Uso

### Para Profesores:

1. **Crear Curso:**
   - Dashboard → Subir Material
   - Selecciona tipo "material" y tipo de contenido

2. **Crear Examen:**
   - Dashboard → Crear Examen
   - **NUEVO:** Selecciona el curso para el examen
   - Agrega preguntas

3. **Gestionar Curso:**
   - Dashboard → Gestionar Cursos
   - Selecciona un curso
   - Puede:
     - Ver alumnos y calificaciones
     - Ver exámenes del curso
     - Editar/eliminar alumnos

4. **Calificar Alumno:**
   - Curso → Ver alumnos → Alumno específico
   - Ve todas las calificaciones del alumno en ese curso

## 🗄️ Estructura de Base de Datos

### Tabla `exams` (Actualizada)
```sql
id INT PRIMARY KEY
course_id INT (NUEVA - FK a courses.id)
title VARCHAR(255)
description TEXT
created_by INT (FK a users.id)
enabled BOOLEAN
created_at DATETIME
```

Los exámenes ahora están ligados a cursos específicos.

## 📝 Detalles Técnicos

- **Lenguaje:** PHP 7.4+
- **Base de Datos:** MySQL 5.7+
- **Seguridad:** Validación de propiedad (profesor solo ve/modifica sus cursos)
- **Cascada:** Al eliminar curso, se eliminan exámenes y calificaciones asociadas
- **Transacciones:** Al eliminar alumno, se eliminan todos sus datos en una transacción

## 🔒 Seguridad

- Solo el profesor que crea un curso puede gestionarlo
- Los alumnos no pueden acceder a páginas de administración
- Las operaciones CRUD validan permisos

## ✨ Mejoras Futuras Sugeridas

- [ ] Inscripción automática de alumnos a cursos
- [ ] Reportes de desempeño por curso
- [ ] Exportar calificaciones a CSV
- [ ] Notificaciones cuando se asigna calificación

---

**Última actualización:** Sistema de gestión de cursos implementado
