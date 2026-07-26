<?php
// backend/canciones_procesar.php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../frontend/login.php");
    exit();
}

require 'conexion.php';

// Convierte "mm:ss" a segundos totales. Devuelve null si el formato es invalido.
function segundosDesdeMinutos(string $valor): ?int {
    if (!preg_match('/^([0-9]{1,2}):([0-5][0-9])$/', trim($valor), $m)) {
        return null;
    }
    return ((int) $m[1] * 60) + (int) $m[2];
}

// ELIMINAR MEDIANTE EL METODO GET 
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];

    // Verificamos que la cancion no tenga reproducciones asociadas antes de borrar
    $check = $pdo->prepare("SELECT COUNT(*) FROM reproducciones WHERE cancion_id = ?");
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        header("Location: ../frontend/canciones.php?msg=en_uso");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM canciones WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../frontend/canciones.php?msg=eliminado");
    exit();
}

// CREAR / ACTUALIZAR MEDIANTE EL METODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    $discoId = (int) ($_POST['disco_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $duracion = segundosDesdeMinutos($_POST['duracion'] ?? '');

    // VALIDACION: disco valido, titulo no vacio, formato mm:ss correcto y entre 0:30 y 6:00
    if ($discoId <= 0 || $titulo === '' || $duracion === null || $duracion < 30 || $duracion > 360) {
        header("Location: ../frontend/canciones.php?msg=error");
        exit();
    }

    if ($accion === 'crear') {
        $stmt = $pdo->prepare("INSERT INTO canciones (disco_id, titulo, duracion_seg) VALUES (?, ?, ?)");
        $stmt->execute([$discoId, $titulo, $duracion]);
        header("Location: ../frontend/canciones.php?msg=guardado");
        exit();

    } elseif ($accion === 'actualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE canciones SET disco_id = ?, titulo = ?, duracion_seg = ? WHERE id = ?");
        $stmt->execute([$discoId, $titulo, $duracion, $id]);
        header("Location: ../frontend/canciones.php?msg=actualizado");
        exit();
    }
}

header("Location: ../frontend/canciones.php");
exit();