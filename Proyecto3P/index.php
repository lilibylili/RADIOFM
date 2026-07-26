<?php
// index.php (raiz del proyecto)
// Redirige segun si hay sesion activa o no
session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: frontend/dashboard.php");
} else {
    header("Location: frontend/login.php");
}
exit();