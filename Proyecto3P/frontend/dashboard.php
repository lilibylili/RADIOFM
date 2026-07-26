<?php
// frontend/dashboard.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio FM - Panel principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-radio mb-4">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-broadcast"></i>Radio FM</span>
        <div>
            <span class="navbar-text me-3 text-white-50">
                Usuario: <?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <a href="../backend/logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </a>
        </div>
    </div>
</nav>


<div class="container">
    <h4 class="mb-4">Panel principal</h4>

    <div class="row g-4 justify-content-center">

        <div class="col-md-4">
            <a href="grupos.php" class="text-decoration-none">
                <div class="card card-radio h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill" style="font-size: 2.2rem; color: var(--radio-yellow);"></i>
                        <h5 class="mt-3 mb-1 text-dark">Grupos</h5>
                        <small class="text-muted">Bandas y artistas registrados</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="discos.php" class="text-decoration-none">
                <div class="card card-radio h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-disc-fill" style="font-size: 2.2rem; color: var(--radio-yellow);"></i>
                        <h5 class="mt-3 mb-1 text-dark">Discos</h5>
                        <small class="text-muted">Álbumes de cada grupo</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="canciones.php" class="text-decoration-none">
                <div class="card card-radio h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-music-note-beamed" style="font-size: 2.2rem; color: var(--radio-yellow);"></i>
                        <h5 class="mt-3 mb-1 text-dark">Canciones</h5>
                        <small class="text-muted">Canciones de cada disco</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="discjockeys.php" class="text-decoration-none">
                <div class="card card-radio h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-mic-fill" style="font-size: 2.2rem; color: var(--radio-yellow);"></i>
                        <h5 class="mt-3 mb-1 text-dark">Discjockeys</h5>
                        <small class="text-muted">Locutores del programa</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="reproducciones.php" class="text-decoration-none">
                <div class="card card-radio h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-play-circle-fill" style="font-size: 2.2rem; color: var(--radio-yellow);"></i>
                        <h5 class="mt-3 mb-1 text-dark">Reproducciones</h5>
                        <small class="text-muted">Historial de canciones tocadas</small>
                    </div>
                </div>
            </a>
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