<?php
require_once __DIR__ . '/../models/GeneradorModel.php';

class GeneradorController {
    private GeneradorModel $model;

    public function __construct() {
        $this->model = new GeneradorModel();
    }

    public function index(): void {
        $pageTitle    = 'Generador de Contraseñas';
        $pageSubtitle = 'Crea contraseñas seguras y personalizadas al instante';
        $resultado    = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $longitud  = max(4, min(64, intval($_POST['longitud']  ?? 12)));
            $mayus     = isset($_POST['mayusculas']);
            $nums      = isset($_POST['numeros']);
            $simbolos  = isset($_POST['simbolos']);

            $resultado = $this->model->generar($longitud, $mayus, $nums, $simbolos);
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/generador/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
