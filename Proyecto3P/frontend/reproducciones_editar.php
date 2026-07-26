<?php
// frontend/reproducciones_editar.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM reproducciones WHERE id = ?");
$stmt->execute([$id]);
$repro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$repro) {
    header("Location: reproducciones.php?msg=error");
    exit();
}

$canciones = $pdo->query("
    SELECT canciones.id, canciones.titulo, grupos.nombre_grupo
    FROM canciones
    INNER JOIN discos ON canciones.disco_id = discos.id
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY canciones.titulo ASC
")->fetchAll(PDO::FETCH_ASSOC);

$djs = $pdo->query("SELECT id, nombres, apellidos FROM discjockeys ORDER BY nombres ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Editar reproducción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-radio">
                    <div class="card-header"><i class="bi bi-pencil"></i> Editar reproducción</div>
                    <div class="card-body">
                        <form action="../backend/reproducciones_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="id" value="<?= $repro['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Canción</label>
                                <select name="cancion_id" class="form-select" required>
                                    <?php foreach ($canciones as $c): ?>
                                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $repro['cancion_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c['titulo']) ?> — <?= htmlspecialchars($c['nombre_grupo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discjockey</label>
                                <select name="discjockey_id" class="form-select" required>
                                    <?php foreach ($djs as $dj): ?>
                                        <option value="<?= $dj['id'] ?>" <?= $dj['id'] == $repro['discjockey_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dj['nombres'] . ' ' . $dj['apellidos']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Comentario (opcional)</label>
                                <input type="text" name="comentario" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($repro['comentario'] ?? '') ?>">
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar cambios</button>
                            <a href="reproducciones.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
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