<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\tiposadscripciones\TiposadscripcionesController;
use app\models\dto\tiposadscripciones\TiposadscripcionesDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class TiposadscripcionesService
{
    public function __construct() {}

    public function insertTiposadscripciones($tiposadscripcionesDto)
    {
        $tiposadscripcionesController = new TiposadscripcionesController();
        return json_encode($tiposadscripcionesController->insertTiposadscripciones($tiposadscripcionesDto));
    }

    public function selectTiposadscripciones($tiposadscripcionesDto, $opts = [])
    {
        $tiposadscripcionesController = new TiposadscripcionesController();
        return json_encode($tiposadscripcionesController->selectTiposadscripciones($tiposadscripcionesDto, null, $opts));
    }

    public function updateTiposadscripciones($tiposadscripcionesDto)
    {
        $tiposadscripcionesController = new TiposadscripcionesController();
        return json_encode($tiposadscripcionesController->updateTiposadscripciones($tiposadscripcionesDto));
    }

}

$cveTipoAdscripcion = $_POST["cveTipoAdscripcion"] ?? null;
$desTipoAdscripcion = $_POST["desTipoAdscripcion"] ?? null;
$activo = $_POST["activo"] ?? null;
$fechaRegistro = $_POST["fechaRegistro"] ?? null;
$fechaModificacion = $_POST["fechaModificacion"] ?? null;

$accion = $_POST["accion"] ?? null;

$tiposadscripcionesService = new TiposadscripcionesService();
$tiposadscripcionesDto = new TiposadscripcionesDTO();

$tiposadscripcionesDto->setCveTipoAdscripcion($cveTipoAdscripcion);
$tiposadscripcionesDto->setDesTipoAdscripcion($desTipoAdscripcion);
$tiposadscripcionesDto->setActivo($activo);
$tiposadscripcionesDto->setFechaRegistro($fechaRegistro);
$tiposadscripcionesDto->setFechaModificacion($fechaModificacion);

$from = $_POST["from"] ?? null;
$to = $_POST["to"] ?? null;
$field = $_POST["field"] ?? null;
$type = $_POST["type"] ?? null;
$limit = $_POST["limit"] ?? null;
$offset = $_POST["offset"] ?? null;

$opts = [];
if ($accion === "selectTiposadscripciones") {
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
    case 'insertTiposadscripciones':
        echo $tiposadscripcionesService->insertTiposadscripciones($tiposadscripcionesDto);
        break;

    case 'selectTiposadscripciones':
        echo $tiposadscripcionesService->selectTiposadscripciones($tiposadscripcionesDto, $opts);
        break;

    case 'updateTiposadscripciones':
        echo $tiposadscripcionesService->updateTiposadscripciones($tiposadscripcionesDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
