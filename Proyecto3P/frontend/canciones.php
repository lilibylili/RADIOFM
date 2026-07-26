<?php
// frontend/canciones.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

// JOIN de dos niveles: cancion -> disco -> grupo
$stmt = $pdo->query("
    SELECT canciones.id, canciones.titulo, canciones.duracion_seg,
           discos.titulo AS titulo_disco, grupos.nombre_grupo
    FROM canciones
    INNER JOIN discos ON canciones.disco_id = discos.id
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY canciones.id DESC
");
$canciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Discos para el select (mostramos "Disco - Grupo" para que se ubique facil)
$discos = $pdo->query("
    SELECT discos.id, discos.titulo, grupos.nombre_grupo
    FROM discos
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY grupos.nombre_grupo ASC, discos.titulo ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Convertimos segundos a formato mm:ss para mostrar mas claro
function formatoDuracion(int $segundos): string {
    $min = intdiv($segundos, 60);
    $seg = $segundos % 60;
    return sprintf('%d:%02d', $min, $seg);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Canciones</title>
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
    <span class="module-badge mb-3 d-inline-block"><i class="bi bi-music-note-beamed"></i> Módulo de canciones</span>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'guardado'): ?>
            <div class="alert alert-success">Canción guardada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'actualizado'): ?>
            <div class="alert alert-success">Canción actualizada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-warning">Canción eliminada correctamente.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">Todos los campos son obligatorios y la duración debe ser válida.</div>
        <?php elseif ($_GET['msg'] == 'en_uso'): ?>
            <div class="alert alert-danger">No se puede eliminar: esta canción tiene reproducciones registradas.</div>
        <?php elseif ($_GET['msg'] == 'sin_discos'): ?>
            <div class="alert alert-warning">Primero registra al menos un disco antes de crear canciones.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-plus-circle"></i> Nueva canción</div>
                <div class="card-body">
                    <?php if (empty($discos)): ?>
                        <p class="text-muted mb-0">No hay discos registrados todavía. Ve al módulo de discos y crea uno primero.</p>
                    <?php else: ?>
                        <form action="../backend/canciones_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="crear">

                            <div class="mb-3">
                                <label class="form-label">Disco</label>
                                <select name="disco_id" class="form-select" required>
                                    <option value="" disabled selected>Elija un disco...</option>
                                    <?php foreach ($discos as $d): ?>
                                        <option value="<?= $d['id'] ?>">
                                            <?= htmlspecialchars($d['titulo']) ?> — <?= htmlspecialchars($d['nombre_grupo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Título de la canción</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duración (mm:ss)</label>
                                <input type="text" name="duracion" class="form-control" required
                                       pattern="^[0-9]{1,2}:[0-5][0-9]$"
                                       placeholder="Ej: 3:45"
                                       title="Formato mm:ss, ejemplo 3:45">
                                <small class="text-muted">Entre 0:30 y 6:00 minutos</small>
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar canción</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-list-ul"></i> Canciones registradas</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-radio align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Disco</th>
                                    <th>Grupo</th>
                                    <th>Duración</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($canciones as $c): ?>
                                <tr>
                                    <td><?= $c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['titulo']) ?></td>
                                    <td><?= htmlspecialchars($c['titulo_disco']) ?></td>
                                    <td><?= htmlspecialchars($c['nombre_grupo']) ?></td>
                                    <td><?= formatoDuracion((int) $c['duracion_seg']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="canciones_editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../backend/canciones_procesar.php?eliminar=<?= $c['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Confirma que desea eliminar esta canción?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($canciones)): ?>
                                <tr><td colspan="6" class="text-center text-muted">No hay canciones registradas.</td></tr>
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