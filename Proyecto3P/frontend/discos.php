<?php
// frontend/discos.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

// Traemos los discos junto con el nombre del grupo (JOIN)
$stmt = $pdo->query("
    SELECT discos.id, discos.titulo, discos.anio_lanzamiento, grupos.nombre_grupo
    FROM discos
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY discos.id DESC
");
$discos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traemos todos los grupos para el select del formulario
$grupos = $pdo->query("SELECT id, nombre_grupo FROM grupos ORDER BY nombre_grupo ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Discos</title>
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
    <span class="module-badge mb-3 d-inline-block"><i class="bi bi-disc-fill"></i> Módulo de discos</span>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'guardado'): ?>
            <div class="alert alert-success">Disco guardado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'actualizado'): ?>
            <div class="alert alert-success">Disco actualizado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-warning">Disco eliminado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">Todos los campos son obligatorios y el año debe ser válido.</div>
        <?php elseif ($_GET['msg'] == 'en_uso'): ?>
            <div class="alert alert-danger">No se puede eliminar: este disco tiene canciones registradas.</div>
        <?php elseif ($_GET['msg'] == 'sin_grupos'): ?>
            <div class="alert alert-warning">Primero registra al menos un grupo antes de crear discos.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-plus-circle"></i> Nuevo disco</div>
                <div class="card-body">
                    <?php if (empty($grupos)): ?>
                        <p class="text-muted mb-0">No hay grupos registrados todavía. Ve al módulo de grupos y crea uno primero.</p>
                    <?php else: ?>
                        <form action="../backend/discos_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="crear">

                            <div class="mb-3">
                                <label class="form-label">Grupo</label>
                                <select name="grupo_id" class="form-select" required>
                                    <option value="" disabled selected>Elija un grupo...</option>
                                    <?php foreach ($grupos as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nombre_grupo']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Título del disco</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Año de lanzamiento</label>
                                <input type="number" name="anio_lanzamiento" class="form-control" required min="1930" max="<?= date('Y') ?>">
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar disco</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-list-ul"></i> Discos registrados</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-radio align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Grupo</th>
                                    <th>Año</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($discos as $d): ?>
                                <tr>
                                    <td><?= $d['id'] ?></td>
                                    <td><?= htmlspecialchars($d['titulo']) ?></td>
                                    <td><?= htmlspecialchars($d['nombre_grupo']) ?></td>
                                    <td><?= $d['anio_lanzamiento'] ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="discos_editar.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../backend/discos_procesar.php?eliminar=<?= $d['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Confirma que desea eliminar este disco?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($discos)): ?>
                                <tr><td colspan="5" class="text-center text-muted">No hay discos registrados.</td></tr>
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