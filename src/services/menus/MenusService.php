<?php

require_once __DIR__ . '/../../../autoload.php';
require_once __DIR__ . '/../../helpers/ServiceGuard.php';

use app\controllers\menus\MenusController;
use app\models\dto\menus\MenusDTO;

class MenusService
{
    public function __construct() {}

    public function insertMenu($menusDto)
    {
        $menusController = new MenusController();
        return json_encode($menusController->insertMenu($menusDto));
    }

    public function selectMenus($menusDto, $opts = [])
    {
        $menusController = new MenusController();
        return json_encode($menusController->selectMenus($menusDto, null, $opts));
    }

    public function updateMenu($menusDto)
    {
        $menusController = new MenusController();
        return json_encode($menusController->updateMenu($menusDto));
    }
    
    public function deleteMenu($menusDto)
    {
        $menusController = new MenusController();
        return json_encode($menusController->deleteMenu($menusDto));
    }
    
    public function consultarMenusSistema($menusDto)
    {
        $menusController = new MenusController();
        return json_encode($menusController->consultarMenusSistema($menusDto));
    }

    public function loadMenuSistema()
    {
        $menusController = new MenusController();
        return json_encode($menusController->loadMenuSistema());
    }
}

$idMenu = $_POST['idMenu'] ?? null;
$idSistema = $_POST['idSistema'] ?? null;
$idMenuPadre = $_POST['idMenuPadre'] ?? null;
$titulo = $_POST['titulo'] ?? null;
$vista = $_POST['vista'] ?? null;
$ruta = $_POST['ruta'] ?? null;
$icono = $_POST['icono'] ?? null;
$orden = $_POST['orden'] ?? null;
$esContenedor = $_POST['esContenedor'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$menusService = new MenusService();
$menusDto = new MenusDTO();

$menusDto->setIdMenu($idMenu);
$menusDto->setIdSistema($idSistema);
$menusDto->setIdMenuPadre($idMenuPadre);
$menusDto->setTitulo($titulo);
$menusDto->setVista($vista);
$menusDto->setRuta($ruta);
$menusDto->setIcono($icono);
$menusDto->setOrden($orden);
$menusDto->setEsContenedor($esContenedor);
$menusDto->setActivo($activo);
$menusDto->setFechaRegistro($fechaRegistro);
$menusDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$opts = [];
if ($accion === 'selectMenus') {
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
    case 'insertMenu':
        echo $menusService->insertMenu($menusDto);
        break;

    case 'selectMenus':
        echo $menusService->selectMenus($menusDto, $opts);
        break;

    case 'updateMenu':
        echo $menusService->updateMenu($menusDto);
        break;

    case 'deleteMenu':
        echo $menusService->deleteMenu($menusDto);
        break;

    case 'consultarMenusSistema':
        echo $menusService->consultarMenusSistema($menusDto);
        break;

    case 'loadMenuSistema':
        echo $menusService->loadMenuSistema();
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
