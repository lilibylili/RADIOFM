<?php
// frontend/grupos.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$stmt = $pdo->query("SELECT * FROM grupos ORDER BY id DESC");
$grupos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Grupos</title>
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
    <span class="module-badge mb-3 d-inline-block"><i class="bi bi-people-fill"></i> Módulo de grupos</span>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'guardado'): ?>
            <div class="alert alert-success">Grupo guardado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'actualizado'): ?>
            <div class="alert alert-success">Grupo actualizado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-warning">Grupo eliminado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">Todos los campos son obligatorios.</div>
        <?php elseif ($_GET['msg'] == 'en_uso'): ?>
            <div class="alert alert-danger">No se puede eliminar: este grupo tiene discos registrados.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-plus-circle"></i> Nuevo grupo</div>
                <div class="card-body">
                    <form action="../backend/grupos_procesar.php" method="POST">
                        <input type="hidden" name="accion" value="crear">

                        <div class="mb-3">
                            <label class="form-label">Nombre del grupo</label>
                            <input type="text" name="nombre_grupo" class="form-control" required maxlength="100">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Género musical</label>
                            <input type="text" name="genero_musical" class="form-control" required maxlength="60" placeholder="Ej: Rock, Reggae, Pop">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">País de origen</label>
                            <input type="text" name="pais_origen" class="form-control" required maxlength="60">
                        </div>

                        <button type="submit" class="btn btn-radio w-100">Guardar grupo</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-list-ul"></i> Grupos registrados</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-radio align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Género</th>
                                    <th>País</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($grupos as $g): ?>
                                <tr>
                                    <td><?= $g['id'] ?></td>
                                    <td><?= htmlspecialchars($g['nombre_grupo']) ?></td>
                                    <td><?= htmlspecialchars($g['genero_musical']) ?></td>
                                    <td><?= htmlspecialchars($g['pais_origen']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="grupos_editar.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../backend/grupos_procesar.php?eliminar=<?= $g['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Confirma que desea eliminar este grupo?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($grupos)): ?>
                                <tr><td colspan="5" class="text-center text-muted">No hay grupos registrados.</td></tr>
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