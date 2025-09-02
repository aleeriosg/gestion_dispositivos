<?php

require_once '../app/config/config.php';

// Incluimos el archivo de conexión a la base de datos una sola vez
require_once '../app/models/database.php';

class DispositivoController {

    /**
     * Muestra la lista de todos los dispositivos y maneja los filtros.
     * Se accede a través de la URL: /dispositivos
     */
    public function index() {
        $db = conectarDB();
        
        // --- LÓGICA DE FILTROS ---
        $busqueda_actual = $_GET['busqueda'] ?? null;
        $depto_actual = filter_input(INPUT_GET, 'departamento', FILTER_VALIDATE_INT);
        $tipo_actual = filter_input(INPUT_GET, 'tipo', FILTER_VALIDATE_INT);

        
        // --- CONSTRUCCIÓN DE LA CONSULTA SQL ---
        $query = "SELECT e.idEquipo, e.NombreEquipo, e.etiqueta_inventario, e.SerialEquipo, dep.idDpto AS idDepartamento, dep.NombreDpto AS departamento, te.idTipo, te.NombreTipo AS tipo,
                 ct.idToner AS idTonerCompatible 
                  FROM equipos e 
                  JOIN departamentos dep ON e.idDepartamento = dep.idDpto
                  JOIN tiposequipos te ON e.idTipo = te.idTipo LEFT JOIN  compatibilidad_toner ct ON e.idEquipo = ct.idEquipo";

        $where_clauses = [];
        $params = [];
        $types = '';

        if ($busqueda_actual) {
            $where_clauses[] = "(e.NombreEquipo LIKE ? OR e.etiqueta_inventario LIKE ? OR e.SerialEquipo LIKE ?)";
            $param_busqueda = "%" . $busqueda_actual . "%";
            $params[] = &$param_busqueda; 
            $params[] = &$param_busqueda;
            $params[] = &$param_busqueda;
            $types .= 'sss';
        }
        if ($depto_actual) {
            $where_clauses[] = "e.idDepartamento = ?";
            $params[] = &$depto_actual;
            $types .= 'i';
        }
        if ($tipo_actual) {
            $where_clauses[] = "e.idTipo = ?";
            $params[] = &$tipo_actual;
            $types .= 'i';
        }

        if (!empty($where_clauses)) {
            $query .= " WHERE " . implode(' AND ', $where_clauses);
        }
        
        $query .= " ORDER BY e.NombreEquipo ASC";

        // --- EJECUCIÓN SEGURA DE LA CONSULTA ---
        $stmt = $db->prepare($query);

        if (!empty($params)) {
            // Usamos call_user_func_array para vincular un número dinámico de parámetros
            call_user_func_array([$stmt, 'bind_param'], array_merge([$types], $params));
        }

        $stmt->execute();
        $resultado_dispositivos = $stmt->get_result();

        // --- OBTENER DATOS PARA LOS SELECTORES DEL FILTRO ---
        //Obtenemos los datos y los guardamos en arrays para poder reutilizarlos

        $deptos_result = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
        $tipos_result = $db->query("SELECT idTipo, NombreTipo FROM tiposequipos ORDER BY NombreTipo");
        $toners_result = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");


        $deptos = $deptos_result->fetch_all(MYSQLI_ASSOC);
        $tipos = $tipos_result->fetch_all(MYSQLI_ASSOC);
        $toners = $toners_result->fetch_all(MYSQLI_ASSOC);

        // --- RENDERIZAR LA PÁGINA COMPLETA ---
        require_once '../app/views/layouts/header.php';
        // La vista utilizará las variables que hemos definido aquí arriba
        require_once '../app/views/dispositivos/index.php';
        require_once '../app/views/layouts/footer.php';

        $stmt->close();
        $db->close();
    }

    /**
     * Muestra el formulario para crear un nuevo dispositivo y procesa su envío.
     * Se accede a través de la URL: /dispositivos/crear
     */
    public function crear() {
        $db = conectarDB();
        $mensaje = null;
        $errores = [];

        // Si el formulario se envía (método POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Sanitizar y validar datos
            $nombre = $db->real_escape_string($_POST['NombreEquipo'] ?? '');
            $etiqueta = $db->real_escape_string($_POST['etiqueta_inventario'] ?? '');
            $serie = $db->real_escape_string($_POST['SerialEquipo'] ?? '');
            $id_tipo = filter_input(INPUT_POST, 'idTipo', FILTER_VALIDATE_INT);
            $id_departamento = filter_input(INPUT_POST, 'idDpto', FILTER_VALIDATE_INT);
            $id_toner_seleccionado = filter_input(INPUT_POST, 'toner_compatible', FILTER_VALIDATE_INT);

            // Validaciones
            if (!$nombre) $errores[] = "El nombre del dispositivo es obligatorio.";
            if (!$id_tipo) $errores[] = "Debes seleccionar un tipo de dispositivo.";
            if (!$id_departamento) $errores[] = "Debes seleccionar un departamento.";

            // Si no hay errores, procedemos a insertar
            if (empty($errores)) {
                $stmt_equipo = $db->prepare("INSERT INTO equipos (nombreEquipo, etiqueta_inventario, SerialEquipo, idTipo, idDepartamento) VALUES (?, ?, ?, ?, ?)");
                $stmt_equipo->bind_param("sssii", $nombre, $etiqueta, $serie, $id_tipo, $id_departamento);
                
                $resultado_equipo = $stmt_equipo->execute();
                
                if ($resultado_equipo) {

                    // Obtengo el id del equipo recién insertado
                    $id_nuevo_equipo = $db->insert_id;

                    // Ahora insertamos en la tabla compatibilidad_toner si se seleccionó un toner compatible
                    if ($id_toner_seleccionado) {
                        $stmt_toner = $db->prepare("INSERT INTO compatibilidad_toner (idEquipo, idToner) VALUES (?, ?)");
                        $stmt_toner->bind_param("ii", $id_nuevo_equipo, $id_toner_seleccionado);

                        $stmt_toner->execute();
                        $stmt_toner->close();
                    }
                    // Redirigir a la lista de dispositivos para evitar reenvío de formulario
                    header('Location: ' . BASE_URL . 'dispositivos');
                    exit;

                } else {
                    $mensaje = "Error al guardar el dispositivo en la base de datos.";
                }

                $stmt_equipo->close();

            } else {
                // Preparamos los errores para mostrarlos en la vista
                $mensaje = "Por favor, corrige los siguientes errores:";
            }
        }
        
        $deptos_result = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
        $tipos_result = $db->query("SELECT idTipo, NombreTipo, ReqToner FROM tiposequipos ORDER BY NombreTipo");
        $toners_result = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");


        // --- OBTENER DATOS PARA LOS SELECTORES DEL FORMULARIO ---
        $deptos = $deptos_result->fetch_all(MYSQLI_ASSOC);
        $tipos = $tipos_result->fetch_all(MYSQLI_ASSOC);
        $toners = $toners_result->fetch_all(MYSQLI_ASSOC);



        // --- RENDERIZAR LA PÁGINA DEL FORMULARIO ---
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/dispositivos/crear.php';
        require_once '../app/views/layouts/footer.php';
        
        $db->close();
    }


    public function editar($id) {
        //Solo se procesara si es una peticion POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = conectarDB();

            //validar que el id es un entero
            $idEquipo = filter_var($id, FILTER_VALIDATE_INT);
            if (!$idEquipo) {
                header('Location: ' . BASE_URL . 'dispositivos');
                exit;
            }

            //Recoger y sanitizar datos del formulario
            $nombre = $db->real_escape_string($_POST['NombreEquipo'] ?? '');
            $etiqueta = $db->real_escape_string($_POST['etiqueta_inventario'] ?? '');
            $serie = $db->real_escape_string($_POST['SerialEquipo'] ?? '');
            $id_tipo = filter_input(INPUT_POST, 'idTipo', FILTER_VALIDATE_INT);
            $id_departamento = filter_input(INPUT_POST, 'idDpto', FILTER_VALIDATE_INT);
            $id_toner_compatible = filter_input(INPUT_POST, 'toner_compatible', FILTER_VALIDATE_INT);


            //Actualizar la tabla principal 'equipos'
            $stmt_equipo = $db->prepare("UPDATE equipos SET NombreEquipo = ?, etiqueta_inventario = ?, SerialEquipo = ?, idTipo = ?, idDepartamento = ? WHERE idEquipo = ?");
            $stmt_equipo->bind_param("sssiii", $nombre, $etiqueta, $serie, $id_tipo, $id_departamento, $idEquipo);
            $stmt_equipo->execute();
            $stmt_equipo->close();
            
            // Manejar la compatibilidad del tóner (borrar la existente e insertar la nueva si aplica)
            // Este es un enfoque simple y efectivo.
            $stmt_delete_toner = $db->prepare("DELETE FROM compatibilidad_toner WHERE idEquipo = ?");
            $stmt_delete_toner->bind_param("i", $idEquipo);
            $stmt_delete_toner->execute();
            $stmt_delete_toner->close();

            if ($id_toner_compatible) {
                $stmt_insert_toner = $db->prepare("INSERT INTO compatibilidad_toner (idEquipo, idToner) VALUES (?, ?)");
                $stmt_insert_toner->bind_param("ii", $idEquipo, $id_toner_compatible);
                $stmt_insert_toner->execute();
                $stmt_insert_toner->close();
            }

            $db->close();
            
            // Redirigir de vuelta a la lista de dispositivos
            header('Location: ' . BASE_URL . 'dispositivos');
            exit;
        }
    }



 /**
 * Muestra el historial de cambios de tóner con filtros.
 * Se accede a través de la URL: /cambio-toner
 */
public function cambioTonerIndex() {
    $db = conectarDB();
    
    // --- LECTURA DE FILTROS DESDE LA URL ---
    $busqueda_actual = $_GET['busqueda'] ?? null;
    $depto_actual = filter_input(INPUT_GET, 'departamento', FILTER_VALIDATE_INT);
    $fecha_inicio_actual = $_GET['fecha_inicio'] ?? null;
    $fecha_fin_actual = $_GET['fecha_fin'] ?? null;
    
    // --- CONSTRUCCIÓN DE LA CONSULTA SQL DINÁMICA ---
    $query = "SELECT 
                ct.fechaCambio,
                e.NombreEquipo,
                d.NombreDpto,
                t.modeloToner
              FROM cambiostoner ct
              JOIN equipos e ON ct.idEquipo = e.idEquipo
              JOIN departamentos d ON e.idDepartamento = d.idDpto
              JOIN toner t ON ct.idToner = t.idToner";

    $where_clauses = [];
    $params = [];
    $types = '';

    if ($busqueda_actual) {
        $where_clauses[] = "e.NombreEquipo LIKE ?";
        $param_busqueda = "%" . $busqueda_actual . "%";
        $params[] = &$param_busqueda;
        $types .= 's';
    }
    if ($depto_actual) {
        $where_clauses[] = "e.idDepartamento = ?";
        $params[] = &$depto_actual;
        $types .= 'i';
    }
    if ($fecha_inicio_actual) {
        $where_clauses[] = "ct.fechaCambio >= ?";
        $params[] = &$fecha_inicio_actual;
        $types .= 's';
    }
    if ($fecha_fin_actual) {
        $where_clauses[] = "ct.fechaCambio <= ?";
        $params[] = &$fecha_fin_actual;
        $types .= 's';
    }

    if (!empty($where_clauses)) {
        $query .= " WHERE " . implode(' AND ', $where_clauses);
    }
    
    $query .= " ORDER BY ct.fechaCambio DESC";
    
    // --- EJECUCIÓN SEGURA DE LA CONSULTA ---
    $stmt = $db->prepare($query);
    if (!empty($params)) {
        call_user_func_array([$stmt, 'bind_param'], array_merge([$types], $params));
    }
    $stmt->execute();
    $historial_toner = $stmt->get_result();
    
    // --- OBTENER DATOS PARA LOS SELECTORES DEL FILTRO ---
    $deptos = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
    
    // --- RENDERIZAR LA VISTA DEL HISTORIAL ---
    require_once '../app/views/layouts/header.php';
    require_once '../app/views/toner/index.php';
    require_once '../app/views/layouts/footer.php';

    $stmt->close();
    $db->close();
}



/**
 * Muestra y procesa el formulario para registrar un nuevo cambio de tóner.
 * Se accede a través de la URL: /cambio-toner/crear
 */
public function cambioTonerCrear() {
    $db = conectarDB();
    $mensaje = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idEquipo = filter_input(INPUT_POST, 'idEquipo', FILTER_VALIDATE_INT);
        // Ahora admitimos múltiples tóners
        $idTonerArr = $_POST['idToner'] ?? [];
        $cantidadArr = $_POST['cantidad'] ?? [];
        $fechaCambio = $_POST['fechaCambio'] ?? date('Y-m-d'); // Fecha actual por defecto

        // Validaciones básicas
        if (!$idEquipo || empty($idTonerArr) || !$fechaCambio) {
            $mensaje = "Todos los campos son obligatorios.";
        } else {
            // Insertar cabecera en cambiostoner (sin idToner en cabecera)
            $stmt = $db->prepare("INSERT INTO cambiostoner (fechaCambio, idEquipo) VALUES (?, ?)");
            $stmt->bind_param("si", $fechaCambio, $idEquipo);
            if (!$stmt->execute()) {
                $mensaje = "Error al guardar el registro (cabecera).";
            } else {
                $idCambio = $stmt->insert_id;
                $stmt->close();

                // Insertar detalles
                $detalleStmt = $db->prepare("INSERT INTO cambiostoner_detalle (idCambio, idToner, cantidad) VALUES (?, ?, ?)");
                foreach ($idTonerArr as $index => $idT) {
                    $idT = intval($idT);
                    $cant = isset($cantidadArr[$index]) ? intval($cantidadArr[$index]) : 1;
                    if ($idT > 0 && $cant > 0) {
                        $detalleStmt->bind_param("iii", $idCambio, $idT, $cant);
                        $detalleStmt->execute();
                    }
                }
                $detalleStmt->close();

                header('Location: ' . BASE_URL . 'cambio-toner');
                exit;
            }
        }
    }
    
    // Obtener datos para los selectores del formulario
    $query_impresoras = "SELECT e.idEquipo, e.NombreEquipo, e.etiqueta_inventario, d.NombreDpto, d.ubicacion, ct.idToner AS idTonerCompatible
                         FROM equipos e
                         JOIN tiposequipos te ON e.idTipo = te.idTipo
                         JOIN departamentos d ON e.idDepartamento = d.idDpto 
                         LEFT JOIN compatibilidad_toner ct ON e.idEquipo = ct.idEquipo
                         WHERE te.ReqToner = 1";
    $impresoras_result = $db->query($query_impresoras);
    $impresoras = $impresoras_result->fetch_all(MYSQLI_ASSOC);
    
    $toners_result = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");
    $toners = $toners_result->fetch_all(MYSQLI_ASSOC);

    // Renderizar la vista del formulario
    require_once '../app/views/layouts/header.php';
    require_once '../app/views/toner/crear.php'; // La nueva vista del formulario
    require_once '../app/views/layouts/footer.php';

    $db->close();
}


/**
 * Genera un comprobante en PDF para un cambio de tóner.
 * URL: /cambio-toner/generar-pdf
 */
public function generarPdfCambioToner() {
    //Se incluye la libreria FPDF
    require_once __DIR__ . '/../libs/fpdf.php';

    
    // Obtener datos de la URL
    $idEquipo = filter_input(INPUT_GET, 'equipo', FILTER_VALIDATE_INT);
    $idToner = filter_input(INPUT_GET, 'toner', FILTER_VALIDATE_INT); // kept for backwards compatibility
    $fecha = $_GET['fecha'] ?? date('Y-m-d');
    if (!$idEquipo) {
        die("Error: Faltan datos para generar el PDF.");
    }

    // Obtener los nombres y los tóners desde la base de datos
    $db = conectarDB();
    $queryEquipo = "SELECT e.NombreEquipo, d.NombreDpto FROM equipos e JOIN departamentos d ON e.idDepartamento = d.idDpto WHERE e.idEquipo = ?";
    $stmt = $db->prepare($queryEquipo);
    $stmt->bind_param("i", $idEquipo);
    $stmt->execute();
    $resultado = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$resultado) {
        $db->close();
        die("Error: No se encontraron los datos del equipo.");
    }

    $nombreEquipo = $resultado['NombreEquipo'];
    $nombreDpto = $resultado['NombreDpto'];

    // Obtener detalles: si se pasó 'toner' por compatibilidad, mantener compatibilidad
    $tonersParaPdf = [];
    if ($idToner) {
        $tstmt = $db->prepare("SELECT modeloToner FROM toner WHERE idToner = ?");
        $tstmt->bind_param("i", $idToner);
        $tstmt->execute();
        $r = $tstmt->get_result()->fetch_assoc();
        if ($r) $tonersParaPdf[] = ['modeloToner' => $r['modeloToner'], 'cantidad' => 1];
        $tstmt->close();
    } else {
        // Intentar leer idCambio si se envía
        $idCambio = filter_input(INPUT_GET, 'idCambio', FILTER_VALIDATE_INT);
        if ($idCambio) {
            $dstmt = $db->prepare("SELECT t.modeloToner, d.cantidad FROM cambiostoner_detalle d JOIN toner t ON d.idToner = t.idToner WHERE d.idCambio = ?");
            $dstmt->bind_param("i", $idCambio);
            $dstmt->execute();
            $res = $dstmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $tonersParaPdf[] = ['modeloToner' => $row['modeloToner'], 'cantidad' => $row['cantidad']];
            }
            $dstmt->close();
        }
    }
    $db->close();

    if (empty($tonersParaPdf)) {
        die("Error: No hay tóners para generar el PDF.");
    }

    // --- CREACIÓN DEL PDF CON FPDF ---
    $pdf = new FPDF('P', 'mm', 'Letter');
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    // Título
    $pdf->Cell(0, 10, utf8_decode('Comprobante de Salida de Tóner'), 0, 1, 'C');
    $pdf->Ln(10); // Salto de línea

    // Fecha
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Fecha: ' . date("d/m/Y", strtotime($fecha)), 0, 1, 'R');
    $pdf->Ln(10);
    
    // Párrafo de descripción
    $pdf->SetFont('Arial', '', 12);
    $texto = "Por medio de la presente se certifica la salida del siguiente consumible con destino a la Torre Empresarial, para ser entregado al Departamento de $nombreDpto para uso en el equipo $nombreEquipo.";
    $pdf->MultiCell(0, 7, utf8_decode($texto));
    $pdf->Ln(30);
    
    // Tabla con los consumibles
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Cantidad', 1, 0, 'C');
    $pdf->Cell(150, 10, 'Modelo del Consumible', 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 12);
    foreach ($tonersParaPdf as $item) {
        $pdf->Cell(40, 10, utf8_decode($item['cantidad']), 1, 0, 'C');
        $pdf->Cell(150, 10, utf8_decode($item['modeloToner']), 1, 1, 'C');
    }
    $pdf->Ln(60);

    // Firmas
    $pdf->Cell(95, 10, '_________________________', 0, 0, 'C');
    $pdf->Cell(95, 10, '_________________________', 0, 1, 'C');
    $pdf->Cell(95, 7, 'Entregado por', 0, 0, 'C');
    $pdf->Cell(95, 7, 'Recibido por', 0, 1, 'C');

    // Salida del PDF
    $pdf->Output('I', 'salida_toner.pdf');
    exit;
}






/*ESTE ES EL PRIMER MODELO DE FORMULARIO PARA CAMBIO DE TONER*/
    /**
     * Muestra y procesa el formulario de cambio de tóner.
     * Se accede a través de la URL: /cambio-toner
     */
  /*  public function cambioToner() {
        $db = conectarDB();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_dispositivo = filter_input(INPUT_POST, 'impresora', FILTER_VALIDATE_INT);
            $observaciones = $db->real_escape_string($_POST['observaciones'] ?? '');

            if ($id_dispositivo) {
                // Obtener datos de la impresora para el historial
                $res_impresora = $db->query("SELECT toner_compatible FROM dispositivos WHERE id = $id_dispositivo");
                $impresora = $res_impresora->fetch_assoc();
                $toner_usado = $impresora['toner_compatible'];

                // Insertar en el historial usando sentencias preparadas
                $stmt = $db->prepare("INSERT INTO historial_acciones (id_dispositivo, tipo_accion, descripcion_toner, observaciones, fecha_accion) VALUES (?, 'Cambio de Toner', ?, ?, NOW())");
                $stmt->bind_param("iss", $id_dispositivo, $toner_usado, $observaciones);
                
                if ($stmt->execute()) {
                    $mensaje = '<div class="alert alert-success">Cambio de tóner registrado correctamente.</div>';
                } else {
                    $mensaje = '<div class="alert alert-danger">Error al registrar el cambio de tóner.</div>';
                }
                $stmt->close();
            }
        }
        
        // --- OBTENER DATOS PARA LOS SELECTORES DEL FORMULARIO ---
        $impresoras = $db->query("SELECT d.id, d.nombre_dispositivo, d.toner_compatible, dep.nombre as departamento FROM dispositivos d JOIN tipos_dispositivo td ON d.id_tipo = td.id JOIN departamentos dep ON d.id_departamento = dep.id WHERE td.nombre = 'Impresora' AND d.estado != 'De baja' ORDER BY d.nombre_dispositivo");
        $deptos = $db->query("SELECT id, nombre FROM departamentos ORDER BY nombre");

        // --- RENDERIZAR LA PÁGINA ---
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/dispositivos/cambio_toner.php';
        require_once '../app/views/layouts/footer.php';
        
        $db->close();
    }*/
}