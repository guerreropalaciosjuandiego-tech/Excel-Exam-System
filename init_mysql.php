<?php
// Ejecutar una vez desde el navegador o CLI para crear la base de datos MySQL y datos de ejemplo
require __DIR__ . '/config.php';

try{
    // Conectar al servidor (sin seleccionar base) para crear la base si no existe
    $dsnNoDb = "mysql:host={$DB_HOST};port={$DB_PORT};charset=utf8mb4";
    $pdo = new PDO($dsnNoDb, $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$DB_NAME}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Conectar a la base de datos recién creada
    $db = get_db();

    // Crear tablas
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(50) NOT NULL DEFAULT 'student'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $db->exec("CREATE TABLE IF NOT EXISTS courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        filename VARCHAR(255) NOT NULL,
        uploaded_by INT,
        type VARCHAR(50) DEFAULT 'material',
        created_at DATETIME,
        FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $db->exec("CREATE TABLE IF NOT EXISTS exams (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_id INT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        created_by INT NOT NULL,
        enabled BOOLEAN DEFAULT FALSE,
        created_at DATETIME,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $db->exec("CREATE TABLE IF NOT EXISTS exam_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        exam_id INT NOT NULL,
        question_text TEXT NOT NULL,
        answer_text TEXT,
        question_order INT,
        FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $db->exec("CREATE TABLE IF NOT EXISTS exam_attempts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        exam_id INT NOT NULL,
        student_id INT NOT NULL,
        score DECIMAL(3,2),
        attempt_date DATETIME,
        answers LONGTEXT,
        FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $db->exec("CREATE TABLE IF NOT EXISTS grades (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        course_id INT,
        exam_id INT,
        grade DECIMAL(3,2),
        notes TEXT,
        assigned_by INT,
        assigned_date DATETIME,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,
        FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE SET NULL,
        FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Insertar datos de ejemplo si no existen usuarios
    $count = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if($count === 0){
        $pw1 = password_hash('secret123', PASSWORD_DEFAULT);
        $pw2 = password_hash('student123', PASSWORD_DEFAULT);
        $ins = $db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
        $ins->execute(['Profesor Ejemplo','teacher@example.com',$pw1,'teacher']);
        $ins->execute(['Alumno Ejemplo','student@example.com',$pw2,'student']);

        // Crear un curso de ejemplo y archivo
        if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0777, true);
        $sampleFile = 'sample_course.txt';
        file_put_contents(__DIR__.'/uploads/'.$sampleFile, "Este es un archivo de ejemplo para el curso.\n");

        $teacherId = $db->query("SELECT id FROM users WHERE email = 'teacher@example.com' LIMIT 1")->fetchColumn();
        $stmt = $db->prepare('INSERT INTO courses (title,description,filename,uploaded_by,created_at) VALUES (?,?,?,?,?)');
        $stmt->execute(['Curso de ejemplo','Descripción del curso de ejemplo',$sampleFile,$teacherId,date('Y-m-d H:i:s')]);
    }

    echo "MySQL: base de datos y datos de ejemplo creados en {$DB_NAME}.";
} catch (Exception $e){
    echo 'Error: ' . $e->getMessage();
}
