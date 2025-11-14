<?php
session_start();

// Verificar si el usuario no ha iniciado sesión
if (!isset($_SESSION['idUsuarios'])) {
    // Si estamos en un controlador, redirigir al login
    if (strpos($_SERVER['PHP_SELF'], 'controllers') !== false) {
        header('Location: ../login.php');
        exit();
    } else {
        // Si estamos en una vista
        header('Location: ../../login.php');
        exit();
    }
}