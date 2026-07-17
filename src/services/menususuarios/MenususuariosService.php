<?php

require_once __DIR__ . '/../../../autoload.php';
require_once __DIR__ . '/../../helpers/ServiceGuard.php';

use app\controllers\menususuarios\MenususuariosController;
use app\models\dto\menususuarios\MenususuariosDTO;

class MenususuariosService
{
    public function __construct() {}

    public function guardarMenuusuario($menususuariosDto, $permisos)
    {
        $menususuariosController = new MenususuariosController();
        return json_encode($menususuariosController->guardarMenuusuario($menususuariosDto, $permisos));
    }

    public function selectMenususuarios($menususuariosDto, $opts = [])
    {
        $menususuariosController = new MenususuariosController();
        return json_encode($menususuariosController->selectMenususuarios($menususuariosDto, null, $opts));
    }
    
    public function mostrarUsuarios($params)
    {
        $menususuariosController = new MenususuariosController();
        return json_encode($menususuariosController->mostrarUsuarios($params));
    }
}

$idMenuUsuario = $_POST['idMenuUsuario'] ?? null;
$idUsuario = $_POST['idUsuario'] ?? null;
$idPerfil = $_POST['idPerfil'] ?? null;
$idMenu = $_POST['idMenu'] ?? null;
$cvePermiso = $_POST['cvePermiso'] ?? null;
$permitido = $_POST['permitido'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$menususuariosService = new MenususuariosService();
$menususuariosDto = new MenususuariosDTO();

$menususuariosDto->setIdMenuUsuario($idMenuUsuario);
$menususuariosDto->setIdUsuario($idUsuario);
$menususuariosDto->setIdPerfil($idPerfil);
$menususuariosDto->setIdMenu($idMenu);
$menususuariosDto->setCvePermiso($cvePermiso);
$menususuariosDto->setPermitido($permitido);
$menususuariosDto->setActivo($activo);
$menususuariosDto->setFechaRegistro($fechaRegistro);
$menususuariosDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$opts = [];
if ($accion === 'selectMenususuarios') {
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
    case 'guardarMenuusuario':
        $permisos['C'] = $_POST['C'];
        $permisos['R'] = $_POST['R'];
        $permisos['U'] = $_POST['U'];
        $permisos['D'] = $_POST['D'];
        $permisos['idPerfil'] = $_POST['idPerfil'];

        echo $menususuariosService->guardarMenuusuario($menususuariosDto, $permisos);
        break;

    case 'selectMenususuarios':
        echo $menususuariosService->selectMenususuarios($menususuariosDto, $opts);
        break;

    case 'mostrarUsuarios':
        $params['nombre'] = $_POST['nombre'];
        $params['cveServidorp'] = $_POST['cveServidorp'];
        $params['usuario'] = $_POST['usuario'];
        $params['idAdscripcion'] = $_POST['idAdscripcion'];

        echo $menususuariosService->mostrarUsuarios($params);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
