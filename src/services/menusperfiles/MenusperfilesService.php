<?php

require_once __DIR__ . '/../../../autoload.php';
require_once __DIR__ . '/../../helpers/ServiceGuard.php';

use app\controllers\menusperfiles\MenusperfilesController;
use app\models\dto\menusperfiles\MenusperfilesDTO;

class MenusperfilesService
{
    public function __construct() {}

    public function guardarMenuperfil($menusperfilesDto, $permisos)
    {
        $menusperfilesController = new MenusperfilesController();
        return json_encode($menusperfilesController->guardarMenuperfil($menusperfilesDto, $permisos));
    }

    public function selectMenusperfiles($menusperfilesDto, $opts = [])
    {
        $menusperfilesController = new MenusperfilesController();
        return json_encode($menusperfilesController->selectMenusperfiles($menusperfilesDto, null, $opts));
    }
}

$idMenuPerfil = $_POST['idMenuPerfil'] ?? null;
$idPerfil = $_POST['idPerfil'] ?? null;
$idMenu = $_POST['idMenu'] ?? null;
$cvePermiso = $_POST['cvePermiso'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$menusperfilesService = new MenusperfilesService();
$menusperfilesDto = new MenusperfilesDTO();

$menusperfilesDto->setIdMenuPerfil($idMenuPerfil);
$menusperfilesDto->setIdPerfil($idPerfil);
$menusperfilesDto->setIdMenu($idMenu);
$menusperfilesDto->setCvePermiso($cvePermiso);
$menusperfilesDto->setActivo($activo);
$menusperfilesDto->setFechaRegistro($fechaRegistro);
$menusperfilesDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$opts = [];
if ($accion === 'selectMenusperfiles') {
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
    case 'guardarMenuperfil':
        $permisos['C'] = $_POST['C'];
        $permisos['R'] = $_POST['R'];
        $permisos['U'] = $_POST['U'];
        $permisos['D'] = $_POST['D'];
        
        echo $menusperfilesService->guardarMenuperfil($menusperfilesDto, $permisos);
        break;

    case 'selectMenusperfiles':
        echo $menusperfilesService->selectMenusperfiles($menusperfilesDto, $opts);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
