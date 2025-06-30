<?php

require_once '../app/models/database.php';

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
        $db = conectarDB();

        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;

        $resultados = [];
        if ($fecha_inicio && $fecha_fin){
            $query = "SELECT ct.fechaCambio, e.NombreEquipo, d.NombreDpto, t.modeloToner
                     FROM cambiostoner ct JOIN equipos e ON ct.idEquipo = e.idEquipo JOIN
                     departamentos d ON e.idDepartamento = d.idDpto JOIN toner t ON
                     ct.idToner = t.idToner WHERE ct.fechaCambio BETWEEN ? AND ? ORDER BY ct.fechaCambio DESC";

            $stmt = $db->prepare($query);
            $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
            $stmt->execute();

            $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        }

        $db->close();

        //Renderizar la vista específica para este reporte
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/toner_por_fecha.php';
        require_once '../app/views/layouts/footer.php';
    }

    /*
    Genera y muestra el reporte de cambios de toner por impresora.
    URL: /reportes/historial-impresora
    */
    public function historialPorImpresora() {
        $db = conectarDB();

        $idImpresora = filter_input(INPUT_GET, 'idImpresora', FILTER_VALIDATE_INT);
        $fecha_inicio = $_GET['fecha_inicio'] ?? '1970-01-01';
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');

        $resultados = [];
        $info_impresora = null;
        if($idImpresora) {
            //Se obtiene la información de la impresora
            $info_impresora_result = $db->query("SELECT NombreEquipo, etiqueta_inventario FROM equipos
                                     WHERE idEquipo = $idImpresora");
            $info_impresora = $info_impresora_result->fetch_assoc();

            //Consulta del historial
            $query = "SELECT ct.fechaCambio, t.modeloToner FROM cambiostoner ct JOIN toner t ON 
                    ct.idToner = t.idToner WHERE ct.idEquipo = ? AND ct.fechaCambio BETWEEN ? AND ?
                    ORDER BY ct.fechaCambio DESC";
            
            $stmt = $db->prepare($query);
            $stmt->bind_param("iss", $idImpresora, $fecha_inicio, $fecha_fin);

            $stmt->execute();
            $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        }

        $db->close();

        //Renderizar la vista específica para este reporte
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/historial_impresora.php';
        require_once '../app/views/layouts/footer.php';
    }


    /*
    Genera y muestra el reporte de dispositivos por departamento.
    URL: /reportes/dispositivos-por-departamento
    */
    public function dispositivosPorDepartamento() {
        $db = conectarDB();

        $idDepartamento = filter_input(INPUT_GET, 'idDepartamento', FILTER_VALIDATE_INT);

        $resultados =[];
        $info_dpto = null;

        if($idDepartamento) {
            //Obtener información del departamento
            $info_dpto_result = $db->query("SELECT NombreDpto FROM departamentos WHERE idDpto = $idDepartamento");
            $info_dpto = $info_dpto_result->fetch_assoc();

            //Consulta de dispositivos
            $query = "SELECT e.NombreEquipo, e.etiqueta_inventario, e.SerialEquipo, te.NombreTipo FROM
                     equipos e JOIN tiposequipos te ON e.idTipo = te.idTipo WHERE e.idDepartamento = ?
                     ORDER BY te.NombreTipo, e.NombreEquipo";
            $stmt = $db->prepare($query);
            $stmt->bind_param("i", $idDepartamento);

            $stmt->execute();
            $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        }

        $db->close();

        //Renderizar la vista especifica para este reporte
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/reportes/dispositivos_por_dpto.php';
        require_once '../app/views/layouts/footer.php';
    }
}
?>