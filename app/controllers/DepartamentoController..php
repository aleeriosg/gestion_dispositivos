<?php

require_once '.../app/models/database.php';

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
            $nombreDpto = $db->real_scape_string($POST['NombreDpto'] ?? '');

            if (!$nombreDpto) {
                $errores[] = "El nombre del departamento no puede estar vacìo";
            }

            if (empty($errores)) {
                $stmt = $db->prepare("INSERT INTO departamentos (NombreDpto) VALUES (?)");

                $stmt->bind_param("s", $nombreDpto);

                if ($stmt->execute()) {
                    /*Redirige para limpiar el formulario y evitar el 
                    reenvío de los datos y mostrar la lista actualizada*/

                    header('Location: ' . BASE_URL . 'departamentos');
                    exit;

                } else {
                    $mensaje = "Error al registrar el nuevo departamento.";
                }

                $stmt -> close();


            }
        }
    }

}