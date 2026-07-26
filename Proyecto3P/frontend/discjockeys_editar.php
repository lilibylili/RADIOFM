<?php
// frontend/discjockeys_editar.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM discjockeys WHERE id = ?");
$stmt->execute([$id]);
$dj = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dj) {
    header("Location: discjockeys.php?msg=error");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Editar discjockey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-radio">
                    <div class="card-header"><i class="bi bi-pencil"></i> Editar discjockey</div>
                    <div class="card-body">
                        <form action="../backend/discjockeys_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="id" value="<?= $dj['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Nombres</label>
                                <input type="text" name="nombres" class="form-control" required maxlength="60"
                                       value="<?= htmlspecialchars($dj['nombres']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Apellidos</label>
                                <input type="text" name="apellidos" class="form-control" required maxlength="60"
                                       value="<?= htmlspecialchars($dj['apellidos']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required maxlength="100"
                                       value="<?= htmlspecialchars($dj['email']) ?>">
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1"
                                       <?= $dj['activo'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="activo">Activo</label>
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar cambios</button>
                            <a href="discjockeys.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<footer class="footer-radio">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="footer-brand"><i class="bi bi-broadcast"></i> Radio FM</div>
                <small>Todos los derechos reservados - Liliana Averos 2026</small>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="social-item"><i class="bi bi-facebook"></i> @radiofm.ec</div>
                <div class="social-item"><i class="bi bi-instagram"></i> @radiofm.ec</div>
                <div class="social-item"><i class="bi bi-tiktok"></i> @radiofm.ec</div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>