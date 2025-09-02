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
        $deptos_result = $db->query("SELECT idDpto, NombreDpto, ubicacion FROM departamentos ORDER BY NombreDpto");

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
            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }
    }

    
    /**
     * Genera un PDF para un movimiento de salida.
     * URL: /movimientos/generar-pdf-salida
     */
    public function generarPdfSalida() {
        require_once __DIR__ . '/../libs/fpdf.php';
        
        $dptoNombre = $_GET['dptoNombre'] ?? 'No especificado';
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $items_raw = $_GET['items'] ?? [];

        if (empty($items_raw)) {
            die("No hay items para generar el comprobante.");
        }

        $itemsAgrupados = [];
        foreach ($items_raw as $item_str) {
            
            list($tipo, $nombre, $cantidad) = explode('|', $item_str);
            
            
            if (isset($itemsAgrupados[$nombre])) {
                $itemsAgrupados[$nombre]['cantidad'] += (int)$cantidad;
            } else {
                $itemsAgrupados[$nombre] = [
                    'tipo' => $tipo,
                    'cantidad' => (int)$cantidad
                ];
            }
        }

        // --- CREACIÓN DEL PDF ---
        $pdf = new FPDF('P', 'mm', 'Letter');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Ln(10);
        
        $pdf->Cell(0, 10, utf8_decode('Comprobante de Salida'), 0, 1, 'C');
        $pdf->Ln(6);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Fecha de Salida: ' . date("d/m/Y", strtotime($fecha)), 0, 1, 'R');
        $pdf->Ln(20);

        $texto = "Por medio de la presente se certifica la salida de los siguientes items con destino a la Torre Empresarial, para ser entregados al Departamento de " . utf8_decode($dptoNombre) . ".";
        $pdf->MultiCell(0, 7, $texto);
        $pdf->Ln(10);
        
        // Tabla de items
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(30, 10, 'Cantidad', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Tipo', 1, 0, 'C');
        $pdf->Cell(125, 10, utf8_decode('Descripción'), 1, 1, 'C');
        
        $pdf->SetFont('Arial', '', 12);
        foreach ($itemsAgrupados as $nombre => $data) {
            $pdf->Cell(30, 10, $data['cantidad'], 1, 0, 'C');
            $pdf->Cell(40, 10, utf8_decode(ucfirst($data['tipo'])), 1, 0, 'C');
            $pdf->Cell(125, 10, utf8_decode($nombre), 1, 1, 'C');
        }
        $pdf->Ln(30);

        // Firmas
        $pdf->Cell(95, 10, '_________________________', 0, 0, 'C');
        $pdf->Cell(95, 10, '_________________________', 0, 1, 'C');
        $pdf->Cell(95, 7, 'Entregado por', 0, 0, 'C');
        $pdf->Cell(95, 7, 'Recibido por', 0, 1, 'C');

        $pdf->Output('I', 'Comprobante_Salida.pdf');
        exit;
    }
}