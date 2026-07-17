<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\personas\PersonasController;
use app\models\dto\personas\PersonasDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class PersonasService
{
    public function __construct() {}

    public function insertPersonas($personasDto)
    {
        $personasController = new PersonasController();
        return json_encode($personasController->insertPersonas($personasDto));
    }

    public function selectPersonas($personasDto, $opts = [])
    {
        $personasController = new PersonasController();
        return json_encode($personasController->selectPersonas($personasDto, null, $opts));
    }

    public function updatePersonas($personasDto)
    {
        $personasController = new PersonasController();
        return json_encode($personasController->updatePersonas($personasDto));
    }

}

$idPersona = $_POST["idPersona"] ?? null;
$nombre = $_POST["nombre"] ?? null;
$paterno = $_POST["paterno"] ?? null;
$materno = $_POST["materno"] ?? null;
$curp = $_POST["curp"] ?? null;
$rfc = $_POST["rfc"] ?? null;
$sexo = $_POST["sexo"] ?? null;
$fechaNacimiento = $_POST["fechaNacimiento"] ?? null;
$correo = $_POST["correo"] ?? null;
$telefono = $_POST["telefono"] ?? null;
$origenSistemas = $_POST["origenSistemas"] ?? null;
$activo = $_POST["activo"] ?? null;
$fechaRegistro = $_POST["fechaRegistro"] ?? null;
$fechaModificacion = $_POST["fechaModificacion"] ?? null;

$accion = $_POST["accion"] ?? null;

$personasService = new PersonasService();
$personasDto = new PersonasDTO();

$personasDto->setIdPersona($idPersona);
$personasDto->setNombre($nombre);
$personasDto->setPaterno($paterno);
$personasDto->setMaterno($materno);
$personasDto->setCurp($curp);
$personasDto->setRfc($rfc);
$personasDto->setSexo($sexo);
$personasDto->setFechaNacimiento($fechaNacimiento);
$personasDto->setCorreo($correo);
$personasDto->setTelefono($telefono);
$personasDto->setOrigenSistemas($origenSistemas);
$personasDto->setActivo($activo);
$personasDto->setFechaRegistro($fechaRegistro);
$personasDto->setFechaModificacion($fechaModificacion);

$from = $_POST["from"] ?? null;
$to = $_POST["to"] ?? null;
$field = $_POST["field"] ?? null;
$type = $_POST["type"] ?? null;
$limit = $_POST["limit"] ?? null;
$offset = $_POST["offset"] ?? null;

$opts = [];
if ($accion === "selectPersonas") {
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
    case 'insertPersonas':
        echo $personasService->insertPersonas($personasDto);
        break;

    case 'selectPersonas':
        echo $personasService->selectPersonas($personasDto, $opts);
        break;

    case 'updatePersonas':
        echo $personasService->updatePersonas($personasDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
