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
        $query = "SELECT e.idEquipo, e.NombreEquipo, e.etiqueta_inventario, e.SerialEquipo, dep.NombreDpto AS departamento, te.NombreTipo AS tipo 
                  FROM equipos e 
                  JOIN departamentos dep ON e.idDepartamento = dep.idDpto
                  JOIN tiposequipos te ON e.idTipo = te.idTipo";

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
        $deptos = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
        $tipos = $db->query("SELECT idTipo, NombreTipo FROM tiposequipos ORDER BY NombreTipo");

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
        
        // --- OBTENER DATOS PARA LOS SELECTORES DEL FORMULARIO ---
        $deptos = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
        $tipos = $db->query("SELECT idTipo, NombreTipo FROM tiposequipos ORDER BY NombreTipo");
        $toners = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");



        // --- RENDERIZAR LA PÁGINA DEL FORMULARIO ---
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/dispositivos/crear.php';
        require_once '../app/views/layouts/footer.php';
        
        $db->close();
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
    // (Necesitamos la lista de departamentos para el desplegable)
    $deptos = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
    
    // --- RENDERIZAR LA VISTA DEL HISTORIAL ---
    require_once '../app/views/layouts/header.php';
    // La vista usará las variables: $historial_toner, $deptos, y las variables de los filtros.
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
        $idToner = filter_input(INPUT_POST, 'idToner', FILTER_VALIDATE_INT);
        $fechaCambio = $_POST['fechaCambio'] ?? date('Y-m-d'); // Fecha actual por defecto

        if ($idEquipo && $idToner && $fechaCambio) {
            $stmt = $db->prepare("INSERT INTO cambiostoner (fechaCambio, idEquipo, idToner) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $fechaCambio, $idEquipo, $idToner);

            if ($stmt->execute()) {
                header('Location: ' . BASE_URL . 'cambio-toner');
                exit;
            } else {
                $mensaje = "Error al guardar el registro.";
            }
            $stmt->close();
        } else {
            $mensaje = "Todos los campos son obligatorios.";
        }
    }
    
    // Obtener datos para los selectores del formulario
    $query_impresoras = "SELECT e.idEquipo, e.NombreEquipo, e.etiqueta_inventario, d.NombreDpto 
                         FROM equipos e
                         JOIN tiposequipos te ON e.idTipo = te.idTipo
                         JOIN departamentos d ON e.idDepartamento = d.idDpto
                         WHERE te.ReqToner = 1";
    $impresoras = $db->query($query_impresoras);
    
    $toners = $db->query("SELECT idToner, modeloToner FROM toner ORDER BY modeloToner");

    // Renderizar la vista del formulario
    require_once '../app/views/layouts/header.php';
    require_once '../app/views/toner/crear.php'; // La nueva vista del formulario
    require_once '../app/views/layouts/footer.php';

    $db->close();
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