# ⚡ INSTALACIÓN RÁPIDA - Gestión de Cursos

## ✅ Sistema Implementado

Se ha completado la implementación del **sistema de gestión de cursos** con todas las características solicitadas.

---

## 🔧 3 PASOS PARA COMENZAR

### ✓ Paso 1: Ejecutar Migración (1 minuto)

Abra en navegador:
```
http://localhost/Excel/migrate2.php
```

**Debería ver:**
```
✓ 'exams' ya tiene 'course_id'
```

*(Si es base de datos nueva, esto ya estará listo)*

---

### ✓ Paso 2: Iniciar Sesión (30 segundos)

Abra: `http://localhost/Excel/`

Inicie sesión como **PROFESOR:**
```
Email: teacher@example.com
Contraseña: secret123
```

---

### ✓ Paso 3: Usar Gestionar Cursos (1 minuto)

Desde Dashboard:
1. Haga clic en **"Gestionar Cursos"** (botón verde en dashboard)
2. Seleccione un curso existente
3. ¡Comience a gestionar alumnos y exámenes!

---

## 🎯 FUNCIONES DISPONIBLES

### En "Gestionar Cursos":

#### 📚 Ver Alumnos:
- [ ] Lista de estudiantes
- [ ] Promedio por alumno
- [ ] **Editar** alumno
- [ ] **Eliminar** alumno
- [ ] Ver calificaciones del alumno en el curso

#### 📝 Ver Exámenes:
- [ ] Lista de exámenes del curso
- [ ] Estado (habilitado/deshabilitado)
- [ ] Cantidad de intentos
- [ ] Ver respuestas de estudiantes
- [ ] Editar examen
- [ ] Habilitar/Deshabilitar

---

## 📖 DOCUMENTACIÓN

Para más información, consulte:

1. **[README_CURSOS.md](README_CURSOS.md)** - Guía completa
2. **[CAMBIOS.md](CAMBIOS.md)** - Cambios técnicos
3. **[status.php](status.php)** - Verificación de sistema

---

## 🎨 INTERFAZ VISUAL

### Flujo en Dashboard (Profesor):

```
┌─────────────────────────────────────────┐
│         PANEL DEL PROFESOR              │
├─────────────────────────────────────────┤
│ 📚 GESTIÓN DE CURSOS Y MATERIAL         │
│ ┌─────────────────────────────────────┐ │
│ │ 📤 Subir Material                   │ │
│ │ 📚 Mis Cursos                       │ │
│ │ ⚙️ GESTIONAR CURSOS (NUEVO!)        │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ ✅ GESTIÓN DE EXÁMENES                  │
│ ┌─────────────────────────────────────┐ │
│ │ ➕ Crear Examen                      │ │
│ │ 📋 Mis Exámenes                     │ │
│ │ 👥 Alumnos                          │ │
│ └─────────────────────────────────────┘ │
└─────────────────────────────────────────┘
```

---

## 🔐 Credenciales de Prueba

| Rol | Email | Contraseña |
|-----|-------|-----------|
| **Profesor** | teacher@example.com | secret123 |
| **Alumno** | student@example.com | student123 |

---

## ⚠️ Si Algo No Funciona

### 1. Verificar estado:
```
http://localhost/Excel/status.php
```

### 2. Si dice "course_id no existe":
```
http://localhost/Excel/migrate2.php
```

### 3. Verificar que está iniciado como profesor:
- Email debe ser: **teacher@example.com**
- En dashboard debe ver botón **"Gestionar Cursos"**

---

## 📊 Lo Que Se Implementó

**6 nuevas páginas:**
1. ✅ manage_courses.php - Gestionar cursos
2. ✅ course_students.php - Alumnos por curso
3. ✅ course_exams.php - Exámenes por curso
4. ✅ course_student_grades.php - Calificaciones
5. ✅ edit_student.php - Editar alumno
6. ✅ delete_student.php - Eliminar alumno

**3 páginas actualizadas:**
1. ✅ create_exam.php - Selector de curso
2. ✅ dashboard.php - Botón gestionar
3. ✅ header.php - Enlace gestionar

**Base de datos:**
1. ✅ Tabla exams con campo course_id

---

## 🚀 Próximas Acciones

### Para empezar AHORA:

1. Abra: `http://localhost/Excel/`
2. Inicie sesión como profesor
3. Vaya a Dashboard
4. Haga clic en **"Gestionar Cursos"** (verde)
5. ¡Explore las nuevas funciones!

---

## 💡 Tips

- **Crear examen:** Dashboard → Crear Examen → Selecciona curso
- **Editar alumno:** Curso → Alumnos → Botón "Editar"
- **Ver calificaciones:** Curso → Alumnos → Alumno → "Ver calificaciones"
- **Eliminar alumno:** Curso → Alumnos → Botón "Eliminar"

---

## 📞 Soporte

Si tiene problemas:
1. Ejecute http://localhost/Excel/status.php
2. Revise [CAMBIOS.md](CAMBIOS.md)
3. Verifique que esté iniciado como profesor

---

**¡Todo listo para usar!** 🎉

Tiempo de instalación: **< 5 minutos**

Características: **Totalmente funcionales**

Documentación: **Completa**
