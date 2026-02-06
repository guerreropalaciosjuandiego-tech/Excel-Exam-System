<?php
// Ejecutar una vez desde el navegador o CLI para crear la base de datos
$dbFile = __DIR__ . '/data/app.db';
if(!is_dir(__DIR__.'/data')) mkdir(__DIR__.'/data', 0777, true);
$db = new PDO('sqlite:'.$dbFile);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'student'
);");

$db->exec("CREATE TABLE IF NOT EXISTS courses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    filename TEXT NOT NULL,
    uploaded_by INTEGER,
    created_at TEXT,
    FOREIGN KEY(uploaded_by) REFERENCES users(id)
);");

// Insertar datos de ejemplo si la tabla 'users' está vacía
$count = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
if($count === 0){
    $pw1 = password_hash('secret123', PASSWORD_DEFAULT);
    $pw2 = password_hash('student123', PASSWORD_DEFAULT);
    $ins = $db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
    $ins->execute(['Profesor Ejemplo','teacher@example.com',$pw1,'teacher']);
    $ins->execute(['Alumno Ejemplo','student@example.com',$pw2,'student']);

    // Crear un curso de ejemplo
    if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0777, true);
    $sampleFile = 'sample_course.txt';
    file_put_contents(__DIR__.'/uploads/'.$sampleFile, "Este es un archivo de ejemplo para el curso.\n");

    $teacherId = $db->query("SELECT id FROM users WHERE email = 'teacher@example.com' LIMIT 1")->fetchColumn();
    $stmt = $db->prepare('INSERT INTO courses (title,description,filename,uploaded_by,created_at) VALUES (?,?,?,?,?)');
    $stmt->execute(['Curso de ejemplo','Descripción del curso de ejemplo',$sampleFile,$teacherId,date('c')]);
}

echo "Base de datos inicializada en: $dbFile";
