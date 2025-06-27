<?php
require_once '../app/models/database.php';

class TipoEquipoController {

    /**
     * Muestra la lista de tipos de equipo y el formulario para añadir uno nuevo.
     * URL: /tipos-equipo
     */
    public function index() {
        $db = conectarDB();
        $mensaje = null;
        $errores = [];

        // Lógica para procesar el formulario de nuevo tipo de equipo
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombreTipo = $db->real_escape_string($_POST['NombreTipo'] ?? '');
            // El valor del checkbox vendrá como 'on' si está marcado. Lo convertimos a 1 o 0.
            $reqToner = isset($_POST['ReqToner']) ? 1 : 0;

            if (!$nombreTipo) {
                $errores[] = "El nombre del tipo de equipo no puede estar vacío.";
            }

            if (empty($errores)) {
                $stmt = $db->prepare("INSERT INTO tiposequipos (NombreTipo, ReqToner) VALUES (?, ?)");
                $stmt->bind_param("si", $nombreTipo, $reqToner);
                if ($stmt->execute()) {
                    header('Location: ' . BASE_URL . 'tipos-equipo');
                    exit;
                } else {
                    $mensaje = "Error al guardar el tipo de equipo. Es posible que ya exista.";
                }
                $stmt->close();
            }
        }
        
        // Obtener la lista de todos los tipos de equipo existentes
        $tipos = $db->query("SELECT idTipo, NombreTipo, ReqToner FROM tiposequipos ORDER BY NombreTipo ASC");
        
        // Renderizar la página completa
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/tipos_equipo/index.php'; // Nueva ruta de vista
        require_once '../app/views/layouts/footer.php';

        $db->close();
    }
}