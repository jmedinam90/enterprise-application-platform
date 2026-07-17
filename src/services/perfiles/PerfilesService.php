<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\perfiles\PerfilesController;
use app\models\dto\perfiles\PerfilesDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class PerfilesService
{
    public function __construct() {}

    public function insertPerfiles($perfilesDto)
    {
        $perfilesController = new PerfilesController();
        return json_encode($perfilesController->insertPerfiles($perfilesDto));
    }

    public function selectPerfiles($perfilesDto, $opts = [])
    {
        $perfilesController = new PerfilesController();
        return json_encode($perfilesController->selectPerfiles($perfilesDto, null, $opts));
    }

    public function updatePerfiles($perfilesDto)
    {
        $perfilesController = new PerfilesController();
        
        $activo = $perfilesDto->getActivo();
        $perfilesDto = $perfilesController->updatePerfiles($perfilesDto);
        if ($activo === "N" && $perfilesDto["status"] === "sucess") {
            $perfilesDto["msj"] = "Eliminado Correctamente";
        }
        return json_encode($perfilesDto);
    }

}

$idPerfil = $_POST["idPerfil"] ?? null;
$idSistema = $_POST["idSistema"] ?? null;
$nombrePerfil = $_POST["nombrePerfil"] ?? null;
$descripcion = $_POST["descripcion"] ?? null;
$activo = $_POST["activo"] ?? null;
$fechaRegistro = $_POST["fechaRegistro"] ?? null;
$fechaModificacion = $_POST["fechaModificacion"] ?? null;

$accion = $_POST["accion"] ?? null;

$perfilesService = new PerfilesService();
$perfilesDto = new PerfilesDTO();

$perfilesDto->setIdPerfil($idPerfil);
$perfilesDto->setIdSistema($idSistema);
$perfilesDto->setNombrePerfil($nombrePerfil);
$perfilesDto->setDescripcion($descripcion);
$perfilesDto->setActivo($activo);
$perfilesDto->setFechaRegistro($fechaRegistro);
$perfilesDto->setFechaModificacion($fechaModificacion);

$from = $_POST["from"] ?? null;
$to = $_POST["to"] ?? null;
$field = $_POST["field"] ?? null;
$type = $_POST["type"] ?? null;
$limit = $_POST["limit"] ?? null;
$offset = $_POST["offset"] ?? null;

$opts = [];
if ($accion === "selectPerfiles") {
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
    case 'insertPerfiles':
        echo $perfilesService->insertPerfiles($perfilesDto);
        break;

    case 'selectPerfiles':
        echo $perfilesService->selectPerfiles($perfilesDto, $opts);
        break;

    case 'updatePerfiles':
        echo $perfilesService->updatePerfiles($perfilesDto);
        break;

    case 'deletePerfil':
        $perfilesDto->setActivo("N");
        echo $perfilesService->updatePerfiles($perfilesDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
