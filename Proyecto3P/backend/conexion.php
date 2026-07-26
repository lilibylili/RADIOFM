<?php
// backend/conexion.php
declare(strict_types=1);

try {
    $databaseUrl = getenv('DATABASE_URL');

    if ($databaseUrl) {
        // MODO NUBE (Render): PostgreSQL, tomado de la variable de entorno DATABASE_URL
        $driver = 'pgsql';
        $partes = parse_url($databaseUrl);
        $host = $partes['host'];
        $port = $partes['port'] ?? 5432;
        $dbname = ltrim($partes['path'], '/');
        $user = $partes['user'];
        $pass = $partes['pass'];
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require", $user, $pass);
    } else {
        // MODO LOCAL (XAMPP/localhost): SQLite, igual que siempre
        $driver = 'sqlite';
        $pdo = new PDO('sqlite:' . __DIR__ . '/../radiofm.sqlite');
        $pdo->exec("PRAGMA foreign_keys = ON");
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // La sintaxis del ID autoincremental cambia segun el motor
    $idCol = $driver === 'pgsql' ? 'id SERIAL PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';

    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        $idCol,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS grupos (
        $idCol,
        nombre_grupo TEXT NOT NULL,
        genero_musical TEXT NOT NULL,
        pais_origen TEXT NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS discos (
        $idCol,
        grupo_id INTEGER NOT NULL REFERENCES grupos(id),
        titulo TEXT NOT NULL,
        anio_lanzamiento INTEGER NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS canciones (
        $idCol,
        disco_id INTEGER NOT NULL REFERENCES discos(id),
        titulo TEXT NOT NULL,
        duracion_seg INTEGER NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS discjockeys (
        $idCol,
        nombres TEXT NOT NULL,
        apellidos TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        activo INTEGER NOT NULL DEFAULT 1
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS reproducciones (
        $idCol,
        cancion_id INTEGER NOT NULL REFERENCES canciones(id),
        discjockey_id INTEGER NOT NULL REFERENCES discjockeys(id),
        fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        comentario TEXT
    )");

    // ===================== USUARIO ADMIN POR DEFECTO =====================
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('radiofm123', PASSWORD_DEFAULT);
        $stmt2 = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
        $stmt2->execute(['admin', $hash]);
    }

    // ===================== DATOS DE EJEMPLO =====================
    $stmt = $pdo->query("SELECT COUNT(*) FROM grupos");
    if ($stmt->fetchColumn() == 0) {

        $grupos = [
            ['Mama Vudu', 'Rock', 'Ecuador'],
            ['Da Pawn', 'Indie Rock', 'Ecuador'],
            ['Sudakaya', 'Reggae', 'Ecuador'],
            ['Verdadera Reliquia', 'Rock', 'Ecuador'],
            ['Mana', 'Rock Latino', 'Mexico'],
        ];
        $stmtGrupo = $pdo->prepare("INSERT INTO grupos (nombre_grupo, genero_musical, pais_origen) VALUES (?, ?, ?)");
        foreach ($grupos as $g) {
            $stmtGrupo->execute($g);
        }

        $discos = [
            [1, 'Mama Vudu', 2003],
            [2, 'Common Loon', 2015],
            [3, 'Los del Barrio', 2010],
            [4, 'Reliquia', 2008],
            [5, 'Suenos Liquidos', 1997],
        ];
        $stmtDisco = $pdo->prepare("INSERT INTO discos (grupo_id, titulo, anio_lanzamiento) VALUES (?, ?, ?)");
        foreach ($discos as $d) {
            $stmtDisco->execute($d);
        }

        $canciones = [
            [1, 'Ciudad Sin Ti', 210],
            [1, 'El Mago', 195],
            [2, 'Common Loon', 240],
            [2, 'Volar', 200],
            [3, 'Vamos Pa Guayaquil', 180],
            [3, 'Ska de Barrio', 205],
            [4, 'Reliquia', 220],
            [4, 'Memorias', 190],
            [5, 'En El Muelle De San Blas', 260],
            [5, 'Clavado En Un Bar', 230],
        ];
        $stmtCancion = $pdo->prepare("INSERT INTO canciones (disco_id, titulo, duracion_seg) VALUES (?, ?, ?)");
        foreach ($canciones as $c) {
            $stmtCancion->execute($c);
        }

        $djs = [
            ['Carlos', 'Andrade', 'carlos.andrade@radiofm.ec'],
            ['Maria Fernanda', 'Perez', 'mf.perez@radiofm.ec'],
            ['Jorge', 'Salazar', 'jorge.salazar@radiofm.ec'],
        ];
        $stmtDj = $pdo->prepare("INSERT INTO discjockeys (nombres, apellidos, email) VALUES (?, ?, ?)");
        foreach ($djs as $dj) {
            $stmtDj->execute($dj);
        }

        $reproducciones = [
            [1, 1, 'Cierre del programa matutino'],
            [2, 1, 'Peticion de oyente'],
            [3, 2, 'Bloque de rock nacional'],
            [4, 2, 'Recomendada de la semana'],
            [5, 3, 'Segmento de ska y reggae'],
            [6, 3, 'Peticion de oyente'],
            [7, 1, 'Bloque nocturno'],
            [8, 2, 'Aniversario de la banda'],
            [9, 3, 'Clasico del rock latino'],
            [10, 1, 'Cierre de transmision'],
        ];
        $stmtRepro = $pdo->prepare("INSERT INTO reproducciones (cancion_id, discjockey_id, comentario) VALUES (?, ?, ?)");
        foreach ($reproducciones as $r) {
            $stmtRepro->execute($r);
        }
    }

} catch (PDOException $e) {
    die("Error de conexion: " . $e->getMessage());
}