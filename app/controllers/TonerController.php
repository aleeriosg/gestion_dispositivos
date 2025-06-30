<?php
require_once '../app/models/database.php';

class TonerController {

    /**
     * Muestra la lista de tóners y el formulario para añadir uno nuevo.
     * URL: /toners
     */
    public function index() {
        $db = conectarDB();
        $mensaje = null;
        $errores = [];

        // Lógica para procesar el formulario de nuevo tóner
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $modelo = $db->real_escape_string($_POST['modeloToner'] ?? '');
            $codigo = $db->real_escape_string($_POST['codigoCompatible'] ?? '');

            if (!$modelo) {
                $errores[] = "El modelo del tóner es obligatorio.";
            }

            if (empty($errores)) {
                $stmt = $db->prepare("INSERT INTO toner (modeloToner, codigoCompatible) VALUES (?, ?)");
                $stmt->bind_param("ss", $modelo, $codigo);
                if ($stmt->execute()) {
                    header('Location: ' . BASE_URL . 'toners');
                    exit;
                } else {
                    $mensaje = "Error al guardar el tóner.";
                }
                $stmt->close();
            }
        }
        
        // Obtener la lista de todos los tóners existentes
        $toners = $db->query("SELECT idToner, modeloToner, codigoCompatible FROM toner ORDER BY modeloToner ASC");
        
        // Renderizar la página completa
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/toner_management/index.php'; // Nueva ruta de vista
        require_once '../app/views/layouts/footer.php';

        $db->close();
    }
}