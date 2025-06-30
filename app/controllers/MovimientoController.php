<?php
require_once __DIR__ . '/../models/database.php';
require_once __DIR__ . '/../libs/fpdf.php';

class MovimientoController {

    /**
     * Muestra el formulario para registrar una nueva salida.
     * URL: /movimientos/salida
     */
    public function crearSalida() {
        $db = conectarDB();
        
        // Obtener datos para los selectores del formulario
        $equipos_result = $db->query("SELECT idEquipo, NombreEquipo, etiqueta_inventario FROM equipos ORDER BY NombreEquipo");
        $toners_result = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");
        $deptos_result = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");

        $equipos = $equipos_result->fetch_all(MYSQLI_ASSOC);
        $toners = $toners_result->fetch_all(MYSQLI_ASSOC);
        $departamentos = $deptos_result->fetch_all(MYSQLI_ASSOC);
        
        $db->close();

        require_once '../app/views/layouts/header.php';
        require_once '../app/views/movimientos/salida.php';
        require_once '../app/views/layouts/footer.php';
    }

    /**
     * Procesa y guarda el movimiento de salida múltiple.
     * URL: /movimientos/guardar-salida
     */
    public function guardarSalida() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = conectarDB();

            $items = $_POST['items'] ?? [];
            $id_dpto_destino = filter_input(INPUT_POST, 'id_dpto_destino', FILTER_VALIDATE_INT);
            $observaciones = $db->real_escape_string($_POST['observaciones'] ?? '');
            
            // Asumimos que el idTipoMov para "Salida" es 1
            $idTipoMov = 1; 
            $fecha = date('Y-m-d H:i:s');
            // Generamos un ID de transacción único para agrupar este movimiento
            $id_transaccion = "SAL-" . date('Ymd') . "-" . substr(md5(uniqid(rand(), true)), 0, 5);
            
            if (!empty($items) && $id_dpto_destino) {
                $stmt = $db->prepare("INSERT INTO movimientos (id_transaccion, idTipoMov, idEquipo, idToner, cantidad, id_dpto_destino, fecha, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                
                foreach ($items as $item) {
                    $idEquipo = ($item['tipo'] === 'equipo') ? $item['id'] : null;
                    $idToner = ($item['tipo'] === 'toner') ? $item['id'] : null;
                    $cantidad = $item['cantidad'];
                    $stmt->bind_param("siiisiss", $id_transaccion, $idTipoMov, $idEquipo, $idToner, $cantidad, $id_dpto_destino, $fecha, $observaciones);
                    $stmt->execute();
                }
                $stmt->close();
            }
            $db->close();
            
            // Redirigir a una página de éxito o al historial de movimientos
            header('Location: ' . BASE_URL . 'dashboard'); // Cambiar a la página deseada
            exit;
        }
    }

    // El método para generar PDF también iría aquí.
}