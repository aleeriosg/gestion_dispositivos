<?php
// Carga los controladores que vamos a necesitar. A medida que crezcan,
// se puede usar un "autoloader" para hacer esto automáticamente.
require_once '../app/controllers/DispositivoController.php';
require_once '../app/controllers/PaginasController.php'; // Un nuevo controlador para páginas estáticas

// Obtenemos la URL solicitada, ej: "dispositivos", "dispositivos/crear"
// La limpiamos de caracteres extraños.
$url = filter_var($_GET['url'] ?? '/', FILTER_SANITIZE_URL);
$url_parts = explode('/', $url);

// Instanciamos los controladores
$paginasController = new PaginasController();
$dispositivoController = new DispositivoController();

// Decidimos qué método llamar basado en la URL
// Este es nuestro sistema de enrutamiento (routing)
switch ($url_parts[0]) {
    case '':
    case 'dashboard':
        $paginasController->dashboard();
        break;

    case 'dispositivos':
        if (isset($url_parts[1])) {
            switch ($url_parts[1]) {
                case 'crear':
                    $dispositivoController->crear();
                    break;
                // Aquí irían más rutas como /dispositivos/editar/{id}
                default:
                    $paginasController->error404();
                    break;
            }
        } else {
            $dispositivoController->index();
        }
        break;
        
    case 'cambio-toner':
        $dispositivoController->cambioToner();
        break;

    // Puedes añadir más casos para 'reportes', 'departamentos', etc.

    default:
        $paginasController->error404();
        break;
}