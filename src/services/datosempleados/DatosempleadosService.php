<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\datosempleados\DatosempleadosController;
use app\models\dto\datosempleados\DatosempleadosDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class DatosempleadosService
{
    public function __construct() {}

    public function insertDatosempleados($datosempleadosDto)
    {
        $datosempleadosController = new DatosempleadosController();
        return json_encode($datosempleadosController->insertDatosempleados($datosempleadosDto));
    }

    public function selectDatosempleados($datosempleadosDto, $opts = [])
    {
        $datosempleadosController = new DatosempleadosController();
        return json_encode($datosempleadosController->selectDatosempleados($datosempleadosDto, null, $opts));
    }

    public function updateDatosempleados($datosempleadosDto)
    {
        $datosempleadosController = new DatosempleadosController();
        return json_encode($datosempleadosController->updateDatosempleados($datosempleadosDto));
    }

}

$idEmpleado = $_POST["idEmpleado"] ?? null;
$idPersona = $_POST["idPersona"] ?? null;
$idAdscripcion = $_POST["idAdscripcion"] ?? null;
$cveServidorp = $_POST["cveServidorp"] ?? null;
$activo = $_POST["activo"] ?? null;
$fechaRegistro = $_POST["fechaRegistro"] ?? null;
$fechaModificacion = $_POST["fechaModificacion"] ?? null;

$accion = $_POST["accion"] ?? null;

$datosempleadosService = new DatosempleadosService();
$datosempleadosDto = new DatosempleadosDTO();

$datosempleadosDto->setIdEmpleado($idEmpleado);
$datosempleadosDto->setIdPersona($idPersona);
$datosempleadosDto->setIdAdscripcion($idAdscripcion);
$datosempleadosDto->setCveServidorp($cveServidorp);
$datosempleadosDto->setActivo($activo);
$datosempleadosDto->setFechaRegistro($fechaRegistro);
$datosempleadosDto->setFechaModificacion($fechaModificacion);

$from = $_POST["from"] ?? null;
$to = $_POST["to"] ?? null;
$field = $_POST["field"] ?? null;
$type = $_POST["type"] ?? null;
$limit = $_POST["limit"] ?? null;
$offset = $_POST["offset"] ?? null;

$opts = [];
if ($accion === "selectDatosempleados") {
    if ($from !== null && $to !== null) {
        $opts["where"]["from"] = $from;
        $opts["where"]["to"] = $to;
    }

    if ($field !== null) {
        $opts["order"]["field"] = $field;
        $opts["order"]["type"] = $type ?? "ASC";
    }

    if ($limit !== null && $offset !== null) {
        $opts["pagination"]["limit"] = $limit;
        $opts["pagination"]["offset"] = $offset;
    }
}

switch ($accion) {
    case 'insertDatosempleados':
        echo $datosempleadosService->insertDatosempleados($datosempleadosDto);
        break;

    case 'selectDatosempleados':
        echo $datosempleadosService->selectDatosempleados($datosempleadosDto, $opts);
        break;

    case 'updateDatosempleados':
        echo $datosempleadosService->updateDatosempleados($datosempleadosDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
