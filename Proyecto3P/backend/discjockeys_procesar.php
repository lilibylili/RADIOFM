<?php
// backend/discjockeys_procesar.php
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

    $check = $pdo->prepare("SELECT COUNT(*) FROM reproducciones WHERE discjockey_id = ?");
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        header("Location: ../frontend/discjockeys.php?msg=en_uso");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM discjockeys WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../frontend/discjockeys.php?msg=eliminado");
    exit();
}

// CREAR / ACTUALIZAR MEDIANTE EL METODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $activo = isset($_POST['activo']) ? 1 : 0;

    // VALIDACION: campos no vacios y email con formato correcto
    if ($nombres === '' || $apellidos === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../frontend/discjockeys.php?msg=error");
        exit();
    }

    if ($accion === 'crear') {
        try {
            $stmt = $pdo->prepare("INSERT INTO discjockeys (nombres, apellidos, email, activo) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombres, $apellidos, $email, $activo]);
            header("Location: ../frontend/discjockeys.php?msg=guardado");
        } catch (PDOException $e) {
            // el email es UNIQUE, si ya existe cae aqui
            header("Location: ../frontend/discjockeys.php?msg=email_duplicado");
        }
        exit();

    } elseif ($accion === 'actualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $stmt = $pdo->prepare("UPDATE discjockeys SET nombres = ?, apellidos = ?, email = ?, activo = ? WHERE id = ?");
            $stmt->execute([$nombres, $apellidos, $email, $activo, $id]);
            header("Location: ../frontend/discjockeys.php?msg=actualizado");
        } catch (PDOException $e) {
            header("Location: ../frontend/discjockeys.php?msg=email_duplicado");
        }
        exit();
    }
}

header("Location: ../frontend/discjockeys.php");
exit();