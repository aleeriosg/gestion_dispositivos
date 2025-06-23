<?php
// Incluimos la configuración para tener acceso a BASE_URL
require_once __DIR__ . '/../../config/config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Dispositivos</title>
    <!-- Enlazamos nuestro archivo de estilos personalizado -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="navbar-logo">
                    Gestor de Equipos
                </a>
                <ul class="navbar-menu">
                    <li class="navbar-item">
                        <a href="<?php echo BASE_URL; ?>dispositivos" class="navbar-link">Dispositivos</a>
                    </li>
                    <li class="navbar-item">
                        <a href="<?php echo BASE_URL; ?>cambio-toner" class="navbar-link">Cambio de Tóner</a>
                    </li>
                    <li class="navbar-item">
                        <a href="<?php echo BASE_URL; ?>dispositivos/crear" class="navbar-link">Añadir Dispositivo</a>
                    </li>
                    <li class="navbar-item">
                        <a href="" class="navbar-link">Reportes</a>
                    </li>
                </ul>
                <!-- Opcional: Menú hamburguesa para móviles -->
                <div class="navbar-toggle" id="mobile-menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- El contenido principal de cada página irá aquí -->