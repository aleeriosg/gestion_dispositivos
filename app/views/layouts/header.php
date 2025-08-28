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
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>
<body>



    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="logo-icon">D</div>
                <div class="logo-text">
                    <span class="logo-title">DynaInv</span>
                    <span class="logo-subtitle">Sistema de Gestión</span>
                </div>
            </div>
        </div>


        <nav class="sidebar-nav">
            <div class="nav-section">
                <h3 class="nav-section-title">Principal</h3>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>index.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span class="text">Inicio</span>
                        </a>
                    </li>
                </ul>
            </div>


            <div class="nav-section">
                <h3 class="nav-section-title">Dispositivos</h3>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>dispositivos" class="nav-link">
                            <i class="fas fa-laptop"></i>
                            <span class="text">Dispositivos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>dispositivos/crear" class="nav-link">
                            <i class="fas fa-plus"></i>
                            <span class="text">Añadir Dispositivo</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>tipos-equipo" class="nav-link">
                            <i class="fas fa-bars"></i>
                            <span class="text">Tipo Dispositivos</span>
                        </a>
                    </li>
                </ul>
            </div>


            <div class="nav-section">
                <h3 class="nav-section-title">Acciones</h3>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>cambio-toner" class="nav-link">
                            <i class="fas fa-print"></i>
                            <span class="text">Cambio de Tóner</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>toners" class="nav-link">
                            <i class="fas fa-fill-drip"></i>
                            <span class="text">Nuevo Tóner</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>departamentos" class="nav-link">
                            <i class="fas fa-building"></i>
                            <span class="text">Departamento</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>movimientos/salida" class="nav-link">
                            <i class="fas fa-arrows-left-right"></i>
                            <span class="text">Movimientos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>reportes" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span class="text">Reportes</span>
                        </a>
                    </li>
                </ul>
            </div>


            <!-- Opcional: Menú hamburguesa para móviles -->
            <div class="navbar-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </aside>


    <main class="container">
        <!-- El contenido principal de cada página irá aquí -->