<?php
class PaginasController {
    
    public function dashboard() {
        // Simplemente renderiza la vista del dashboard
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/paginas/dashboard.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function error404() {
        http_response_code(404);
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/paginas/404.php';
        require_once '../app/views/layouts/footer.php';
    }
}