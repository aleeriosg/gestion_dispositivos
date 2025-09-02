<?php

require_once __DIR__ . '/../models/database.php';
require_once __DIR__ . '/../libs/fpdf.php';

class ReporteController {

    /*
    Muestra la pagina principal de reportes con los
    diferentes formularios de filtros
    URL: /reportes
    */
    public function index(){
        $db = conectarDB();

        //Se obtienen los datos necesarios para los filtros de los formularios

        $impresora_result = $db->query("SELECT idEquipo, NombreEquipo, etiqueta_inventario 
                            FROM equipos WHERE idTipo = (SELECT idTipo FROM 
                            tiposequipos WHERE reqtoner = 1)");
        $departamentos_result = $db->query("SELECT idDpto, NombreDpto FROM departamentos");

        $impresoras = $impresora_result->fetch_all(MYSQLI_ASSOC);
        $departamentos = $departamentos_result->fetch_all(MYSQLI_ASSOC);

        $db->close();

        //Solo renderizar la vista que contiene los formularios
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/index.php';
        require_once '../app/views/layouts/footer.php';
    }


    /*
    Genera y muestra el reporte de cambios de toner por rango de fechas.
    URL: /reportes/toner-por-fecha
    */
    public function tonerPorFecha() {
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        $resultados = $this->_fetchTonerDataPorFecha($fecha_inicio, $fecha_fin); // Llama al método privado
        
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/toner_por_fecha.php';
        require_once '../app/views/layouts/footer.php';
    }

    /*
    Genera y muestra el reporte de cambios de toner por impresora.
    URL: /reportes/historial-impresora
    */
    public function historialPorImpresora() {
        $idImpresora = filter_input(INPUT_GET, 'idImpresora', FILTER_VALIDATE_INT);
        $fecha_inicio = $_GET['fecha_inicio'] ?? '1970-01-01';
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        list($resultados, $info_impresora) = $this->_fetchHistorialDataPorImpresora($idImpresora, $fecha_inicio, $fecha_fin); // Llama al método privado
        
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/historial_impresora.php';
        require_once '../app/views/layouts/footer.php';
    }


    /*
    Genera y muestra el reporte de dispositivos por departamento.
    URL: /reportes/dispositivos-por-departamento
    */
    public function dispositivosPorDepartamento() {
        $idDepartamento = filter_input(INPUT_GET, 'idDepartamento', FILTER_VALIDATE_INT);
        list($resultados, $info_dpto) = $this->_fetchDispositivosDataPorDpto($idDepartamento); // Llama al método privado

        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/dispositivos_por_dpto.php';
        require_once '../app/views/layouts/footer.php';
    }


    //Métodos públicos para generar PDFs

    /*PDF para Toner por fecha*/
    public function pdfTonerPorFecha() {
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        $resultados = $this->_fetchTonerDataPorFecha($fecha_inicio, $fecha_fin);

        $pdf = new FPDF('P', 'mm', 'Letter');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, utf8_decode('Reporte de Cambios de Tóner'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 7, utf8_decode('Periodo: Desde ' . date("d/m/Y", strtotime($fecha_inicio)) . ' Hasta ' . date("d/m/Y", strtotime($fecha_fin))), 0, 1, 'C');
        $pdf->Ln(10);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 7, 'Fecha', 1);
        $pdf->Cell(70, 7, 'Equipo', 1);
        $pdf->Cell(50, 7, 'Departamento', 1);
        $pdf->Cell(45, 7, utf8_decode('Tóner'), 1);
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 9);
        foreach ($resultados as $row) {
            $pdf->Cell(30, 7, date("d/m/Y", strtotime($row['fechaCambio'])), 1);
            $pdf->Cell(70, 7, utf8_decode($row['NombreEquipo']), 1);
            $pdf->Cell(50, 7, utf8_decode($row['NombreDpto']), 1);
            $pdf->Cell(45, 7, utf8_decode($row['modeloToner']), 1);
            $pdf->Ln();
        }
        $pdf->Output('D', 'Reporte_Toner_Por_Fecha.pdf');
        exit;
    }

    /*PDF para Historial Impresora*/
    public function pdfHistorialPorImpresora() {
            $idImpresora = filter_input(INPUT_GET, 'idImpresora', FILTER_VALIDATE_INT);
            $fecha_inicio = $_GET['fecha_inicio'] ?? '1970-01-01';
            $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
            list($resultados, $info_impresora) = $this->_fetchHistorialDataPorImpresora($idImpresora, $fecha_inicio, $fecha_fin);

            $pdf = new FPDF('P', 'mm', 'Letter');
            $pdf->AddPage();

            /* Para añadir el logo al reporte
            $pdf->Image('img/logo.png', 10, 8, 33);
            $pdf->Ln(5);
            */

            $pdf->SetFont('Arial', 'B', 14);
            $pdf->Cell(0, 10, utf8_decode('Historial de Cambios de Tóner por Impresora'), 0, 1, 'C');
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(0, 7, utf8_decode($info_impresora['NombreEquipo'] . ' - ' . $info_impresora['etiqueta_inventario']), 0, 1, 'C');
            $pdf->Ln(20);

            $anchoTotalTabla = 40 + 120;
            $posicionXInicio = (215.9 - $anchoTotalTabla) / 2;
            $pdf->SetX($posicionXInicio);

            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(40, 8, 'Fecha del Cambio', 1);
            $pdf->Cell(120, 8, utf8_decode('Modelo de Tóner Utilizado'), 1);
            $pdf->Ln();

            $pdf->SetFont('Arial', '', 9);
            foreach ($resultados as $row) {
                $pdf->SetX($posicionXInicio);
                $pdf->Cell(40, 8, date("d/m/Y", strtotime($row['fechaCambio'])), 1);
                $pdf->Cell(120, 8, utf8_decode($row['modeloToner']), 1);
                $pdf->Ln();
            }
            $pdf->Output('D', 'Historial_Impresora.pdf');
            exit;
    }

    /*PDF para Dispositivos por departamento*/
    public function pdfDispositivosPorDepartamento() {
        $idDepartamento = filter_input(INPUT_GET, 'idDepartamento', FILTER_VALIDATE_INT);
        list($resultados, $info_dpto) = $this->_fetchDispositivosDataPorDpto($idDepartamento);
        
        $pdf = new FPDF('P', 'mm', 'Letter');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, utf8_decode('Inventario de Dispositivos por Departamento'), 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 7, utf8_decode('Departamento: ' . $info_dpto['NombreDpto']), 0, 1, 'C');
        $pdf->Ln(10);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(65, 7, 'Nombre (Modelo)', 1);
        $pdf->Cell(65, 7, 'Etiqueta', 1);
        $pdf->Cell(65, 7, 'Serial', 1);
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 9);
        $currentType = '';
        foreach ($resultados as $row) {
            if ($currentType != $row['NombreTipo']) {
                $currentType = $row['NombreTipo'];
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->SetFont('Arial', '', 9);
            }
            $pdf->Cell(65, 7, utf8_decode($row['NombreEquipo']), 1);
            $pdf->Cell(65, 7, utf8_decode($row['etiqueta_inventario']), 1);
            $pdf->Cell(65, 7, utf8_decode($row['SerialEquipo']), 1);
            $pdf->Ln();
        }
        $pdf->Output('D', 'Dispositivos_Departamento.pdf');
        exit;
    }


    //Métodos privados para obtener los datos
    private function _fetchTonerDataPorFecha($fecha_inicio, $fecha_fin) {
        if (!$fecha_inicio || !$fecha_fin) return [];
        $db = conectarDB();
    // Ahora los tóners se obtienen desde la tabla de detalle
    $query = "SELECT ct.fechaCambio, e.NombreEquipo, d.NombreDpto, t.modeloToner FROM cambiostoner ct 
            JOIN equipos e ON ct.idEquipo = e.idEquipo 
            JOIN departamentos d ON e.idDepartamento = d.idDpto 
            JOIN cambiostoner_detalle cd ON cd.idCambio = ct.idCambio 
            JOIN toner t ON cd.idToner = t.idToner 
            WHERE ct.fechaCambio BETWEEN ? AND ? ORDER BY ct.fechaCambio DESC";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $db->close();
        return $resultados;
    }

    private function _fetchHistorialDataPorImpresora($idImpresora, $fecha_inicio, $fecha_fin) {
        if (!$idImpresora) return [[], null];
        $db = conectarDB();
        $info_impresora_result = $db->query("SELECT NombreEquipo, etiqueta_inventario FROM equipos WHERE idEquipo = $idImpresora");
        $info_impresora = $info_impresora_result->fetch_assoc();
        
    $query = "SELECT ct.fechaCambio, t.modeloToner FROM cambiostoner ct 
            JOIN cambiostoner_detalle cd ON cd.idCambio = ct.idCambio 
            JOIN toner t ON cd.idToner = t.idToner 
            WHERE ct.idEquipo = ? AND ct.fechaCambio BETWEEN ? AND ? ORDER BY ct.fechaCambio DESC";
        $stmt = $db->prepare($query);
        $stmt->bind_param("iss", $idImpresora, $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $db->close();
        return [$resultados, $info_impresora];
    }

    private function _fetchDispositivosDataPorDpto($idDepartamento) {
        if (!$idDepartamento) return [[], null];
        $db = conectarDB();
        $info_dpto_result = $db->query("SELECT NombreDpto FROM departamentos WHERE idDpto = $idDepartamento");
        $info_dpto = $info_dpto_result->fetch_assoc();
        
        $query = "SELECT e.NombreEquipo, e.etiqueta_inventario, e.SerialEquipo, te.NombreTipo FROM equipos e JOIN 
                    tiposequipos te ON e.idTipo = te.idTipo WHERE e.idDepartamento = ? ORDER BY te.NombreTipo, e.NombreEquipo";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $idDepartamento);
        $stmt->execute();
        $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $db->close();
        return [$resultados, $info_dpto];
    }

}
?>