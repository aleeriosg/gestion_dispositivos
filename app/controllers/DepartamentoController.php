<?php

require_once '../app/config/config.php';

// Incluimos el archivo de conexión a la base de datos una sola vez
require_once '../app/models/database.php';

class DepartamentoController {

    /*
    Se va a mostrar la lista de los departamentos y el formulario
    para añadir uno nuevo 
    Se accede a través de la URL: /departamentos
    */

    public function index() {
        $db = conectarDB();
        $mensaje = null;
        $errores = [];

        //Se procesa el formulario del nuevo departamento
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nomDpto = $db->real_escape_string($_POST['NombreDepartamento'] ?? '');

            if (!$nomDpto) {
                $errores[] = "El nombre del departamento no puede estar vacìo";
            
            }
            
            if (empty($errores)) {

                $stmt = $db->prepare("INSERT INTO departamentos (NombreDpto) VALUES (?)");
                $stmt->bind_param("s", $nomDpto);

                if ($stmt->execute()) {
                    /*Redirige para limpiar el formulario y evitar el 
                    reenvío de los datos. Se muestra la lista actualizada*/

                    header('Location: ' . BASE_URL . 'departamentos');
                    exit;

                } else {
                    $mensaje = "Error al registrar el nuevo departamento.";
                }

                $stmt->close();
            }
        }

        //Se obtiene la lista de los departamentos existentes
        $departamentos = $db->query("SELECT idDpto, NombreDpto, ubicacion FROM departamentos ORDER BY NombreDpto ASC");

        //Se renderiza la pagina completa
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/departamentos/index.php';
        require_once '../app/views/layouts/footer.php';
        
        $db->close();
    }

}