<?php
// frontend/canciones_editar.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require '../backend/conexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM canciones WHERE id = ?");
$stmt->execute([$id]);
$cancion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cancion) {
    header("Location: canciones.php?msg=error");
    exit();
}

$discos = $pdo->query("
    SELECT discos.id, discos.titulo, grupos.nombre_grupo
    FROM discos
    INNER JOIN grupos ON discos.grupo_id = grupos.id
    ORDER BY grupos.nombre_grupo ASC, discos.titulo ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Editar canción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-radio">
                    <div class="card-header"><i class="bi bi-pencil"></i> Editar canción</div>
                    <div class="card-body">
                        <form action="../backend/canciones_procesar.php" method="POST">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="id" value="<?= $cancion['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Disco</label>
                                <select name="disco_id" class="form-select" required>
                                    <?php foreach ($discos as $d): ?>
                                        <option value="<?= $d['id'] ?>" <?= $d['id'] == $cancion['disco_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($d['titulo']) ?> — <?= htmlspecialchars($d['nombre_grupo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Título de la canción</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="100"
                                       value="<?= htmlspecialchars($cancion['titulo']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duración (mm:ss)</label>
                                <input type="text" name="duracion" class="form-control" required
                                       pattern="^[0-9]{1,2}:[0-5][0-9]$"
                                       title="Formato mm:ss, ejemplo 3:45"
                                       value="<?= sprintf('%d:%02d', intdiv((int)$cancion['duracion_seg'], 60), $cancion['duracion_seg'] % 60) ?>">
                                <small class="text-muted">Entre 0:30 y 6:00 minutos</small>
                            </div>

                            <button type="submit" class="btn btn-radio w-100">Guardar cambios</button>
                            <a href="canciones.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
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