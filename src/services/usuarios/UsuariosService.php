<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\usuarios\UsuariosController;
use app\helpers\SessionHelper;
use app\models\dto\usuarios\UsuariosDTO;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class UsuariosService
{
    public function __construct() {}

    public function insertUsuarios($usuariosDto, $persona)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->insertUsuarios($usuariosDto, $persona));
    }

    public function selectUsuarios($usuariosDto, $opts = [])
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->selectUsuarios($usuariosDto, null, $opts));
    }
    
    public function mostrarUsuarios($usuariosDto, $opts = [])
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->mostrarUsuarios($usuariosDto, null, $opts));
    }
    
    public function mostrarUsuario($usuariosDto)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->mostrarUsuario($usuariosDto, null));
    }
    
    public function updateUsuarios($usuariosDto, $persona)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->updateUsuarios($usuariosDto, $persona));
    }

    public function generarUsuario($param) {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->generarUsuario($param));
    }

    public function validarUsuario($param) {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->validarUsuario($param));
    }

    public function cambiarPasswd($usuariosDto)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->cambiarPasswd($usuariosDto));
    }

    public function validarPasswd($usuariosDto)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->validarPasswd($usuariosDto));
    }
    
    public function mostrarDatos()
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->mostrarDatos());
    }
    
    public function guardarPerfil($perfil)
    {
        $usuariosController = new UsuariosController();
        return json_encode($usuariosController->guardarPerfil($perfil));
    }
}

$idUsuario = $_POST['idUsuario'] ?? null;
$idPersona = $_POST['idPersona'] ?? null;
$usuario = $_POST['usuario'] ?? null;
$passwd = $_POST['passwd'] ?? null;
$intentosFallidos = $_POST['intentosFallidos'] ?? null;
$bloqueado = $_POST['bloqueado'] ?? null;
$bloqueadoHasta = $_POST['bloqueadoHasta'] ?? null;
$ultimoLogin = $_POST['ultimoLogin'] ?? null;
$habilitado = $_POST['habilitado'] ?? null;
$activo = $_POST['activo'] ?? null;
$fechaRegistro = $_POST['fechaRegistro'] ?? null;
$fechaModificacion = $_POST['fechaModificacion'] ?? null;

$accion = $_POST['accion'] ?? null;

$nombre = $_POST['nombre'] ?? null;
$paterno = $_POST['paterno'] ?? null;
$materno = $_POST['materno'] ?? null;
$sexo = $_POST['sexo'] ?? null;
$curp = $_POST['curp'] ?? null;
$rfc = $_POST['rfc'] ?? null;
$fechaNacimiento = $_POST['fechaNacimiento'] ?? null;
$correo = $_POST['correo'] ?? null;
$telefono = $_POST['telefono'] ?? null;
$cveServidorp = $_POST['cveServidorp'] ?? null;
$idAdscripcion = $_POST['idAdscripcion'] ?? null;
$perfiles = $_POST['perfiles'] ?? null;

$usuariosService = new UsuariosService();
$usuariosDto = new UsuariosDTO();

$usuariosDto->setIdUsuario($idUsuario);
$usuariosDto->setIdPersona($idPersona);
$usuariosDto->setUsuario($usuario);
$usuariosDto->setPasswd($passwd);
$usuariosDto->setIntentosFallidos($intentosFallidos);
$usuariosDto->setBloqueado($bloqueado);
$usuariosDto->setBloqueadoHasta($bloqueadoHasta);
$usuariosDto->setUltimoLogin($ultimoLogin);
$usuariosDto->setHabilitado($habilitado);
$usuariosDto->setActivo($activo);
$usuariosDto->setFechaRegistro($fechaRegistro);
$usuariosDto->setFechaModificacion($fechaModificacion);

$from = $_POST['from'] ?? null;
$to = $_POST['to'] ?? null;
$field = $_POST['field'] ?? null;
$type = $_POST['type'] ?? null;
$limit = $_POST['limit'] ?? null;
$offset = $_POST['offset'] ?? null;

$tipoBusqueda = $_POST['tipoBusqueda'] ?? null;
$txt = $_POST['txt'] ?? null;
$id = $_POST['id'] ?? null;


$persona = [];
if ($accion === 'insertUsuario' || $accion === 'updateUsuario') {
    $persona['nombre'] = $nombre;
    $persona['paterno'] = $paterno;
    $persona['materno'] = $materno;
    $persona['sexo'] = $sexo;
    $persona['curp'] = $curp;
    $persona['rfc'] = $rfc;
    $persona['fechaNacimiento'] = $fechaNacimiento;
    $persona['correo'] = $correo;
    $persona['telefono'] = $telefono;
    $persona['cveServidorp'] = $cveServidorp;
    $persona['idAdscripcion'] = $idAdscripcion;
    $persona['perfiles'] = json_decode($_POST['perfiles'], true);
    $persona['origenSistemas'] = 'S';
}

$opts = [];
if ($accion === 'selectUsuarios' || $accion === 'mostrarUsuarios') {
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

    if ($tipoBusqueda !== null) {
        $opts['tipoBusqueda'] = $tipoBusqueda;
        if ((int) $tipoBusqueda === 1 || (int) $tipoBusqueda === 3) {
            $opts['txt'] = $txt;
            }
            
        if ((int) $tipoBusqueda === 2 || (int) $tipoBusqueda === 4) {
            $opts['id'] = $id;
        }
    }
}

switch ($accion) {
    case 'insertUsuario':
        echo $usuariosService->insertUsuarios($usuariosDto, $persona);
        break;

    case 'selectUsuarios':
        echo $usuariosService->selectUsuarios($usuariosDto, $opts);
        break;

    case 'mostrarUsuarios':
        $opts['tipo'] = $_POST['tipo'] ?? null;
        echo $usuariosService->mostrarUsuarios($usuariosDto, $opts);
        break;
    
    case 'mostrarUsuario':
        echo $usuariosService->mostrarUsuario($usuariosDto);
        break;

    case 'updateUsuario':
        echo $usuariosService->updateUsuarios($usuariosDto, $persona);
        break;
    
    case 'generarUsuario':
        $param['nombre'] = $nombre;
        $param['paterno'] = $paterno;
        $param['materno'] = $materno;

        echo $usuariosService->generarUsuario($param);
        break;
    
    case 'validarUsuario':
        $param['usuario'] = $usuario;
        echo $usuariosService->validarUsuario($param);
        break;
    
    case 'cambiarPasswd':
        echo $usuariosService->cambiarPasswd($usuariosDto);
        break;
    
    case 'validarPasswd':
        echo $usuariosService->validarPasswd($usuariosDto);
        break;
    
    case 'mostrarDatos':
        echo $usuariosService->mostrarDatos();
        break;
    
    case 'guardarPerfil':
        $perfil['telefono'] = $telefono;
        $perfil['correo'] = $correo;
        echo $usuariosService->guardarPerfil($perfil);
        break;

    case 'cambiarPasswdPerfil':
        SessionHelper::isLogged();

        $usuariosDto->setIdUsuario($_SESSION['user']['idUsuario']);
        echo $usuariosService->cambiarPasswd($usuariosDto);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
