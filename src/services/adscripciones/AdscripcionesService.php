<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\adscripciones\AdscripcionesController;
use app\models\dto\adscripciones\AdscripcionesDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class AdscripcionesService
{
    public function __construct() {}

    public function guardarAdscripcion($adscripcionesDto)
    {
        $adscripcionesController = new AdscripcionesController();
        return json_encode($adscripcionesController->guardarAdscripcion($adscripcionesDto));
    }

    public function selectAdscripciones($adscripcionesDto, $opts = [])
    {
        $adscripcionesController = new AdscripcionesController();
        return json_encode($adscripcionesController->selectAdscripciones($adscripcionesDto, null, $opts));
    }

    public function updateAdscripciones($adscripcionesDto)
    {
        $adscripcionesController = new AdscripcionesController();
        $activo = $adscripcionesDto->getActivo();
        $adscripcionesDto = $adscripcionesController->updateAdscripciones($adscripcionesDto);
        if ($activo === 'N' && $adscripcionesDto['status'] === 'success') {
            $adscripcionesDto['msj'] = 'Eliminado Correctamente';
        }
        return json_encode($adscripcionesDto);
    }
}

$idAdscripcion = $_POST['idAdscripcion'] ?? null;
$idAdscripcionPadre = $_POST['idAdscripcionPadre'] ?? null;
$cveTipoAdscripcion = $_POST['cveTipoAdscripcion'] ?? null;
$nombreAdscripcion = $_POST['nombreAdscripcion'] ?? null;
$nomenclatura = $_POST['nomenclatura'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$adscripcionesService = new AdscripcionesService();
$adscripcionesDto = new AdscripcionesDTO();

$adscripcionesDto->setIdAdscripcion($idAdscripcion);
$adscripcionesDto->setIdAdscripcionPadre($idAdscripcionPadre);
$adscripcionesDto->setCveTipoAdscripcion($cveTipoAdscripcion);
$adscripcionesDto->setNombreAdscripcion($nombreAdscripcion);
$adscripcionesDto->setNomenclatura($nomenclatura);
$adscripcionesDto->setActivo($activo);
$adscripcionesDto->setFechaRegistro($fechaRegistro);
$adscripcionesDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$opts = [];
if ($accion === 'selectAdscripciones') {
    if ($from !== null && $to !== null) {
        $opts['where']['from'] = $from;
        $opts['where']['to'] = $to;
    }

    if ($field !== null) {
        $opts['order']['field'] = $field;
        $opts['order']['type'] = $type ?? 'ASC';
    }

    if ($limit !== null && $offset !== null) {
        $opts['pagination']['limit'] = $limit;
        $opts['pagination']['offset'] = $offset;
    }
}

switch ($accion) {
    case 'guardarAdscripcion':
        echo $adscripcionesService->guardarAdscripcion($adscripcionesDto);
        break;

    case 'selectAdscripciones':
        echo $adscripcionesService->selectAdscripciones($adscripcionesDto, $opts);
        break;

    case 'updateAdscripcion':
        echo $adscripcionesService->updateAdscripciones($adscripcionesDto);
        break;

    // case 'deleteAdscripcion':
    //     $adscripcionesDto->setActivo("N");
    //     echo $adscripcionesService->updateAdscripciones($adscripcionesDto);
    //     break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
