<?php
/**
 * Front Controller
 * Enruta las peticiones hacia el controlador correspondiente.
 */

require_once __DIR__ . '/controllers/ColaboradorController.php';
require_once __DIR__ . '/controllers/ReporteController.php';

$accion = $_GET['accion'] ?? 'formulario';

switch ($accion) {

    case 'guardar':
        ColaboradorController::procesarFormulario();
        break;

    case 'reporte':
        ReporteController::mostrar();
        break;

    case 'exportar':
        ReporteController::exportarExcel();
        break;

    default:
        ColaboradorController::mostrarFormulario();
        break;
}