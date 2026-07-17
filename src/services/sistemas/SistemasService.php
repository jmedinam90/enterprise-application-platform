<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\sistemas\SistemasController;
use app\models\dto\sistemas\SistemasDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class SistemasService
{
    public function __construct() {}

    public function insertSistemas($sistemasDto)
    {
        $sistemasController = new SistemasController();
        return json_encode($sistemasController->insertSistemas($sistemasDto));
    }

    public function selectSistemas($sistemasDto, $opts = [])
    {
        $sistemasController = new SistemasController();
        return json_encode($sistemasController->selectSistemas($sistemasDto, null, $opts));
    }

    public function updateSistemas($sistemasDto)
    {
        $sistemasController = new SistemasController();
        return json_encode($sistemasController->updateSistemas($sistemasDto));
    }
    
    public function selectSistemasusuario($params)
    {
        $sistemasController = new SistemasController();
        return json_encode($sistemasController->selectSistemasusuario($params));
    }
}

$idSistema = $_POST['idSistema'] ?? null;
$claveSistema = $_POST['claveSistema'] ?? null;
$nombreSistema = $_POST['nombreSistema'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$sistemasService = new SistemasService();
$sistemasDto = new SistemasDTO();

$sistemasDto->setIdSistema($idSistema);
$sistemasDto->setClaveSistema($claveSistema);
$sistemasDto->setNombreSistema($nombreSistema);
$sistemasDto->setDescripcion($descripcion);
$sistemasDto->setActivo($activo);
$sistemasDto->setFechaRegistro($fechaRegistro);
$sistemasDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$opts = [];
if ($accion === 'selectSistemas') {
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
    case 'insertSistemas':
        echo $sistemasService->insertSistemas($sistemasDto);
        break;

    case 'selectSistemas':
        echo $sistemasService->selectSistemas($sistemasDto, $opts);
        break;

    case 'updateSistemas':
        echo $sistemasService->updateSistemas($sistemasDto);
        break;
    
    case 'selectSistemasusuario':
        $params['idUsuario'] = $_POST['idUsuario'];
        echo $sistemasService->selectSistemasusuario($params);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
