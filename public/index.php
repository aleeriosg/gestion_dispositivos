<?php

// Incluir configuración global
require_once '../app/config/config.php';

require_once '../app/controllers/DispositivoController.php';
require_once '../app/controllers/PaginasController.php';
require_once '../app/controllers/DepartamentoController.php';
require_once '../app/controllers/TonerController.php';
require_once '../app/controllers/tipoEquipoController.php';


// Obtener la URL y limpiarla
$url_raw = $_GET['url'] ?? '/';

// Parseo robusto de la URL
// trim() quita las barras '/' del principio y del final
// filter_var() limpia caracteres inseguros
// explode() la divide en partes
$url_parts = explode('/', filter_var(trim($url_raw, '/'), FILTER_SANITIZE_URL));

// Si la URL estaba vacía o era solo '/', $url_parts[0] estará vacío.
// Lo estandarizamos a 'dashboard' para que sea más claro.
$route = $url_parts[0] === '' ? 'dashboard' : $url_parts[0];



// Instanciamos los controladores
$paginasController = new PaginasController();
$dispositivoController = new DispositivoController();
$departamentoController = new DepartamentoController();
$tipoEquipoController = new TipoEquipoController();

// Enrutamiento basado en la ruta principal
switch ($route) {
    case 'dashboard':
        $paginasController->dashboard();
    break;

    case 'dispositivos':
        // Verificamos si existe una segunda parte en la URL (ej: /dispositivos/crear)
        if (isset($url_parts[1])) {
            switch ($url_parts[1]) {
                case 'crear':
                    $dispositivoController->crear();
                    break;
                case 'editar':
                    // Aquí capturamos el ID de la URL
                    $id = $url_parts[2] ?? null;
                    $dispositivoController->editar($id);
                    break;
                default:
                    $paginasController->error404();
                    break;
            }
        } else {
            // Si solo es /dispositivos, llamamos al método index
            $dispositivoController->index();
        }
    break;
        
    case 'cambio-toner':
    if (isset($url_parts[1])) {
        if ($url_parts[1] === 'crear') {
            $dispositivoController->cambioTonerCrear();
        } elseif ($url_parts[1] === 'generar-pdf') {
            $dispositivoController->generarPdfCambioToner();
        } else {
            $paginasController->error404();
        }
    } else {
        $dispositivoController->cambioTonerIndex();
    }
    break;
    

    case 'departamentos':
        $departamentoController->index();
    break;


    case 'tipos-equipo':
        $tipoEquipoController->index();
    break;


        /*
    case 'toners':
        $tonerController->index();
    break;
        */

    default:
        $paginasController->error404();
    break;

    
}