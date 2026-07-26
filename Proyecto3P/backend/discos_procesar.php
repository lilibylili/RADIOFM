<?php
// backend/discos_procesar.php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../frontend/login.php");
    exit();
}

require 'conexion.php';

//  ELIMINAR MEDIANTE EL METODO GET
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];

    // Verificamos que el disco no tenga canciones asociadas antes de borrar
    $check = $pdo->prepare("SELECT COUNT(*) FROM canciones WHERE disco_id = ?");
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        header("Location: ../frontend/discos.php?msg=en_uso");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM discos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../frontend/discos.php?msg=eliminado");
    exit();
}

// CREAR / ACTUALIZAR MEDIANTE EL METODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    $grupoId = (int) ($_POST['grupo_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $anio = (int) ($_POST['anio_lanzamiento'] ?? 0);

    // VALIDACION: grupo valido, titulo no vacio, anio dentro de un rango logico
    $anioActual = (int) date('Y');
    if ($grupoId <= 0 || $titulo === '' || $anio < 1930 || $anio > $anioActual) {
        header("Location: ../frontend/discos.php?msg=error");
        exit();
    }

    if ($accion === 'crear') {
        $stmt = $pdo->prepare("INSERT INTO discos (grupo_id, titulo, anio_lanzamiento) VALUES (?, ?, ?)");
        $stmt->execute([$grupoId, $titulo, $anio]);
        header("Location: ../frontend/discos.php?msg=guardado");
        exit();

    } elseif ($accion === 'actualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE discos SET grupo_id = ?, titulo = ?, anio_lanzamiento = ? WHERE id = ?");
        $stmt->execute([$grupoId, $titulo, $anio, $id]);
        header("Location: ../frontend/discos.php?msg=actualizado");
        exit();
    }
}

header("Location: ../frontend/discos.php");
exit();