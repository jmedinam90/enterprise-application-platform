<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\usuariosperfiles\UsuariosperfilesController;
use app\models\dto\usuariosperfiles\UsuariosperfilesDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class UsuariosperfilesService
{
    public function __construct() {}

    public function insertUsuariosperfiles($usuariosperfilesDto)
    {
        $usuariosperfilesController = new UsuariosperfilesController();
        return json_encode($usuariosperfilesController->insertUsuariosperfiles($usuariosperfilesDto));
    }

    public function selectUsuariosperfiles($usuariosperfilesDto, $opts = [])
    {
        $usuariosperfilesController = new UsuariosperfilesController();
        return json_encode($usuariosperfilesController->selectUsuariosperfiles($usuariosperfilesDto, null, $opts));
    }

    public function updateUsuariosperfiles($usuariosperfilesDto)
    {
        $usuariosperfilesController = new UsuariosperfilesController();
        return json_encode($usuariosperfilesController->updateUsuariosperfiles($usuariosperfilesDto));
    }

}

$idUsuarioPerfil = $_POST["idUsuarioPerfil"] ?? null;
$idUsuario = $_POST["idUsuario"] ?? null;
$idPerfil = $_POST["idPerfil"] ?? null;
$activo = $_POST["activo"] ?? null;
$fechaRegistro = $_POST["fechaRegistro"] ?? null;
$fechaModificacion = $_POST["fechaModificacion"] ?? null;

$accion = $_POST["accion"] ?? null;

$usuariosperfilesService = new UsuariosperfilesService();
$usuariosperfilesDto = new UsuariosperfilesDTO();

$usuariosperfilesDto->setIdUsuarioPerfil($idUsuarioPerfil);
$usuariosperfilesDto->setIdUsuario($idUsuario);
$usuariosperfilesDto->setIdPerfil($idPerfil);
$usuariosperfilesDto->setActivo($activo);
$usuariosperfilesDto->setFechaRegistro($fechaRegistro);
$usuariosperfilesDto->setFechaModificacion($fechaModificacion);

$from = $_POST["from"] ?? null;
$to = $_POST["to"] ?? null;
$field = $_POST["field"] ?? null;
$type = $_POST["type"] ?? null;
$limit = $_POST["limit"] ?? null;
$offset = $_POST["offset"] ?? null;

$opts = [];
if ($accion === "selectUsuariosperfiles") {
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
    case 'insertUsuariosperfiles':
        echo $usuariosperfilesService->insertUsuariosperfiles($usuariosperfilesDto);
        break;

    case 'selectUsuariosperfiles':
        echo $usuariosperfilesService->selectUsuariosperfiles($usuariosperfilesDto, $opts);
        break;

    case 'updateUsuariosperfiles':
        echo $usuariosperfilesService->updateUsuariosperfiles($usuariosperfilesDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
