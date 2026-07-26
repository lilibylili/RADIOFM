<?php
// frontend/discos_editar.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM discos WHERE id = ?");
$stmt->execute([$id]);
$disco = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$disco) {
    header("Location: discos.php?msg=error");
    exit();
}

$grupos = $pdo->query("SELECT id, nombre_grupo FROM grupos ORDER BY nombre_grupo ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Editar disco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-radio">
                    <div class="card-header"><i class="bi bi-pencil"></i> Editar disco</div>
                    <div class="card-body">
                        <form action="../backend/discos_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="id" value="<?= $disco['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Grupo</label>
                                <select name="grupo_id" class="form-select" required>
                                    <?php foreach ($grupos as $g): ?>
                                        <option value="<?= $g['id'] ?>" <?= $g['id'] == $disco['grupo_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($g['nombre_grupo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Título del disco</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100"
                                       value="<?= htmlspecialchars($disco['titulo']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Año de lanzamiento</label>
                                <input type="number" name="anio_lanzamiento" class="form-control" required min="1930" max="<?= date('Y') ?>"
                                       value="<?= $disco['anio_lanzamiento'] ?>">
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar cambios</button>
                            <a href="discos.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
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