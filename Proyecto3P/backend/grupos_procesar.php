<?php
// backend/grupos_procesar.php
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

    // Verificamos que el grupo no tenga discos asociados antes de borrar
    $check = $pdo->prepare("SELECT COUNT(*) FROM discos WHERE grupo_id = ?");
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        header("Location: ../frontend/grupos.php?msg=en_uso");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM grupos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../frontend/grupos.php?msg=eliminado");
    exit();
}

// CREAR / ACTUALIZAR MEDIANTE EL METODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    $nombreGrupo = trim($_POST['nombre_grupo'] ?? '');
    $generoMusical = trim($_POST['genero_musical'] ?? '');
    $paisOrigen = trim($_POST['pais_origen'] ?? '');

    // VALIDACION: ningun campo puede llegar vacio
    if ($nombreGrupo === '' || $generoMusical === '' || $paisOrigen === '') {
        header("Location: ../frontend/grupos.php?msg=error");
        exit();
    }

    if ($accion === 'crear') {
        $stmt = $pdo->prepare("INSERT INTO grupos (nombre_grupo, genero_musical, pais_origen) VALUES (?, ?, ?)");
        $stmt->execute([$nombreGrupo, $generoMusical, $paisOrigen]);
        header("Location: ../frontend/grupos.php?msg=guardado");
        exit();

    } elseif ($accion === 'actualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE grupos SET nombre_grupo = ?, genero_musical = ?, pais_origen = ? WHERE id = ?");
        $stmt->execute([$nombreGrupo, $generoMusical, $paisOrigen, $id]);
        header("Location: ../frontend/grupos.php?msg=actualizado");
        exit();
    }
}

// si nada coincide, regresamos al modulo
header("Location: ../frontend/grupos.php");
exit();