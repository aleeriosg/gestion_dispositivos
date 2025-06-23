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
        $query = "SELECT e.idEquipo, e.NombreEquipo, e.SerialEquipo, dep.NombreDpto AS departamento, te.NombreTipo AS tipo 
                  FROM equipos e 
                  JOIN departamentos dep ON e.idDepartamento = dep.idDpto
                  JOIN tiposequipos te ON e.idTipo = te.idTipo";

        $where_clauses = [];
        $params = [];
        $types = '';

        if ($busqueda_actual) {
            $where_clauses[] = "(e.NombreEquipo LIKE ? OR e.SerialEquipo LIKE ?)";
            $param_busqueda = "%" . $busqueda_actual . "%";
            $params[] = &$param_busqueda; // El & es importante para bind_param
            $params[] = &$param_busqueda;
            $types .= 'ss';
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
            $nombre = $db->real_escape_string($_POST['nombre_dispositivo'] ?? '');
            $serie = $db->real_escape_string($_POST['numero_serie'] ?? '');
            $id_tipo = filter_input(INPUT_POST, 'id_tipo', FILTER_VALIDATE_INT);
            $id_departamento = filter_input(INPUT_POST, 'id_departamento', FILTER_VALIDATE_INT);
            $toner = $db->real_escape_string($_POST['toner_compatible'] ?? null);

            // Validaciones
            if (!$nombre) $errores[] = "El nombre del dispositivo es obligatorio.";
            if (!$id_tipo) $errores[] = "Debes seleccionar un tipo de dispositivo.";
            if (!$id_departamento) $errores[] = "Debes seleccionar un departamento.";

            // Si no hay errores, procedemos a insertar
            if (empty($errores)) {
                $stmt = $db->prepare("INSERT INTO equipos (nombreEquipo, SerialEquipo, idTipo, idDepartamento) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssiis", $nombre, $serie, $id_tipo, $id_departamento);
                
                $resultado = $stmt->execute();
                
                if ($resultado) {
                    // Redirigir a la lista de dispositivos para evitar reenvío de formulario
                    header('Location: ' . BASE_URL . 'dispositivos');
                    exit;
                } else {
                    $mensaje = "Error al guardar el dispositivo en la base de datos.";
                }
                $stmt->close();
            } else {
                // Preparamos los errores para mostrarlos en la vista
                $mensaje = "Por favor, corrige los siguientes errores:";
            }
        }
        
        // --- OBTENER DATOS PARA LOS SELECTORES DEL FORMULARIO ---
        $deptos = $db->query("SELECT idDpto, NombreDpto FROM departamentos ORDER BY NombreDpto");
        $tipos = $db->query("SELECT idTipo, NombreTipo FROM tiposequipos ORDER BY NombreTipo");

        // --- RENDERIZAR LA PÁGINA DEL FORMULARIO ---
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/dispositivos/crear.php';
        require_once '../app/views/layouts/footer.php';
        
        $db->close();
    }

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