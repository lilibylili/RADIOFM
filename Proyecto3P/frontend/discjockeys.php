<?php
// frontend/discjockeys.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$stmt = $pdo->query("SELECT * FROM discjockeys ORDER BY id DESC");
$djs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Discjockeys</title>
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
    <span class="module-badge mb-3 d-inline-block"><i class="bi bi-mic-fill"></i> Módulo de discjockeys</span>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'guardado'): ?>
            <div class="alert alert-success">Discjockey guardado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'actualizado'): ?>
            <div class="alert alert-success">Discjockey actualizado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'eliminado'): ?>
            <div class="alert alert-warning">Discjockey eliminado correctamente.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">Revisa los campos: nombres, apellidos y un email válido son obligatorios.</div>
        <?php elseif ($_GET['msg'] == 'email_duplicado'): ?>
            <div class="alert alert-danger">Ese email ya está registrado en otro discjockey.</div>
        <?php elseif ($_GET['msg'] == 'en_uso'): ?>
            <div class="alert alert-danger">No se puede eliminar: este discjockey tiene reproducciones registradas.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-plus-circle"></i> Nuevo discjockey</div>
                <div class="card-body">
                    <form action="../backend/discjockeys_procesar.php" method="POST">
                        <input type="hidden" name="accion" value="crear">

                        <div class="mb-3">
                            <label class="form-label">Nombres</label>
                            <input type="text" name="nombres" class="form-control" required maxlength="60">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control" required maxlength="60">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required maxlength="100">
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" checked>
                            <label class="form-check-label" for="activo">Activo</label>
                        </div>

                        <button type="submit" class="btn btn-radio w-100">Guardar discjockey</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-radio">
                <div class="card-header"><i class="bi bi-list-ul"></i> Discjockeys registrados</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-radio align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Email</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($djs as $dj): ?>
                                <tr>
                                    <td><?= $dj['id'] ?></td>
                                    <td><?= htmlspecialchars($dj['nombres']) ?></td>
                                    <td><?= htmlspecialchars($dj['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($dj['email']) ?></td>
                                    <td>
                                        <?php if ($dj['activo']): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="discjockeys_editar.php?id=<?= $dj['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../backend/discjockeys_procesar.php?eliminar=<?= $dj['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Confirma que desea eliminar este discjockey?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($djs)): ?>
                                <tr><td colspan="6" class="text-center text-muted">No hay discjockeys registrados.</td></tr>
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