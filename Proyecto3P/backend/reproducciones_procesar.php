<?php
// backend/reproducciones_procesar.php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../frontend/login.php");
    exit();
}

require 'conexion.php';

// ELIMINAR MEDIANTE EL METODO GET
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM reproducciones WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../frontend/reproducciones.php?msg=eliminado");
    exit();
}

// CREAR / ACTUALIZAR MEDIANTE EL METODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    $cancionId = (int) ($_POST['cancion_id'] ?? 0);
    $djId = (int) ($_POST['discjockey_id'] ?? 0);
    $comentario = trim($_POST['comentario'] ?? '');

    if ($cancionId <= 0 || $djId <= 0) {
        header("Location: ../frontend/reproducciones.php?msg=error");
        exit();
    }

    if ($accion === 'crear') {
        $stmt = $pdo->prepare("INSERT INTO reproducciones (cancion_id, discjockey_id, comentario) VALUES (?, ?, ?)");
        $stmt->execute([$cancionId, $djId, $comentario]);
        header("Location: ../frontend/reproducciones.php?msg=guardado");
        exit();

    } elseif ($accion === 'actualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE reproducciones SET cancion_id = ?, discjockey_id = ?, comentario = ? WHERE id = ?");
        $stmt->execute([$cancionId, $djId, $comentario, $id]);
        header("Location: ../frontend/reproducciones.php?msg=actualizado");
        exit();
    }
}

header("Location: ../frontend/reproducciones.php");
exit();