<?php
// frontend/reproducciones.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$stmt = $pdo->query("
    SELECT reproducciones.id, reproducciones.fecha_hora, reproducciones.comentario,
           canciones.titulo AS titulo_cancion, grupos.nombre_grupo,
           discjockeys.nombres, discjockeys.apellidos
    FROM reproducciones
    INNER JOIN canciones ON reproducciones.cancion_id = canciones.id
    INNER JOIN discos ON canciones.disco_id = discos.id
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    INNER JOIN discjockeys ON reproducciones.discjockey_id = discjockeys.id
    ORDER BY reproducciones.fecha_hora DESC
");
$reproducciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

$canciones = $pdo->query("
    SELECT canciones.id, canciones.titulo, grupos.nombre_grupo
    FROM canciones
    INNER JOIN discos ON canciones.disco_id = discos.id
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY canciones.titulo ASC
")->fetchAll(PDO::FETCH_ASSOC);

$djs = $pdo->query("SELECT id, nombres, apellidos FROM discjockeys WHERE activo = 1 ORDER BY nombres ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Reproducciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-radio mb-4">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-broadcast"></i>Radio FM</span>
        <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-arrow-left"></i> Volver al panel
            </a>
            <a href="../backend/logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </a>
        </div>
    </div>
</nav>


<div class="container">
    <span class="module-badge mb-3 d-inline-block"><i class="bi bi-play-circle-fill"></i> Módulo de reproducciones</span>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'guardado'): ?>
            <div class="alert alert-success">Reproducción registrada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'actualizado'): ?>
            <div class="alert alert-success">Reproducción actualizada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-warning">Reproducción eliminada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">Selecciona una canción y un discjockey válidos.</div>
        <?php elseif ($_GET['msg'] == 'sin_datos'): ?>
            <div class="alert alert-warning">Necesitas al menos una canción y un discjockey activo registrados.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-plus-circle"></i> Nueva reproducción</div>
                <div class="card-body">
                    <?php if (empty($canciones) || empty($djs)): ?>
                        <p class="text-muted mb-0">Necesitas al menos una canción y un discjockey activo antes de registrar reproducciones.</p>
                    <?php else: ?>
                        <form action="../backend/reproducciones_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="crear">

                            <div class="mb-3">
                                <label class="form-label">Canción</label>
                                <select name="cancion_id" class="form-select" required>
                                    <option value="" disabled selected>Elija una canción...</option>
                                    <?php foreach ($canciones as $c): ?>
                                        <option value="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['titulo']) ?> — <?= htmlspecialchars($c['nombre_grupo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discjockey</label>
                                <select name="discjockey_id" class="form-select" required>
                                    <option value="" disabled selected>Elija un discjockey...</option>
                                    <?php foreach ($djs as $dj): ?>
                                        <option value="<?= $dj['id'] ?>">
                                            <?= htmlspecialchars($dj['nombres'] . ' ' . $dj['apellidos']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Comentario (opcional)</label>
                                <input type="text" name="comentario" class="form-control" maxlength="150" placeholder="Ej: petición de oyente">
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Registrar reproducción</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-list-ul"></i> Historial de reproducciones</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-radio align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Canción</th>
                                    <th>Grupo</th>
                                    <th>Discjockey</th>
                                    <th>Fecha</th>
                                    <th>Comentario</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reproducciones as $r): ?>
                                <tr>
                                    <td><?= $r['id'] ?></td>
                                    <td><?= htmlspecialchars($r['titulo_cancion']) ?></td>
                                    <td><?= htmlspecialchars($r['nombre_grupo']) ?></td>
                                    <td><?= htmlspecialchars($r['nombres'] . ' ' . $r['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($r['fecha_hora']) ?></td>
                                    <td><?= htmlspecialchars($r['comentario'] ?? '') ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="reproducciones_editar.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../backend/reproducciones_procesar.php?eliminar=<?= $r['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Confirma que desea eliminar este registro?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($reproducciones)): ?>
                                <tr><td colspan="7" class="text-center text-muted">No hay reproducciones registradas.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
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