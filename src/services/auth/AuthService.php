<?php

require_once __DIR__ . '/../../../autoload.php';

use app\models\dto\usuarios\UsuariosDTO;
use app\controllers\auth\AuthController;

class AuthService {
    public function __construct() {}

    public function login($usuarioDto, $contexto)
    {
        $authController = new AuthController();
        $extraLogin['claveSistema'] = 'EAP';
        return json_encode($authController->login($usuarioDto, $extraLogin, $contexto));
    }

    public function selectPerfilesSistema()
    {
        $authController = new AuthController();
        return json_encode($authController->selectPerfilesSistema());
    }
    
    public function selectPerfilSistema($perfil)
    {
        $authController = new AuthController();
        return json_encode($authController->selectPerfilSistema($perfil));
    }

    public function limpiarPerfilSistema()
    {
        $authController = new AuthController();
        return json_encode($authController->limpiarPerfilSistema());
    }

    public function logout()
    {
        $authController = new AuthController();
        return json_encode($authController->logout());
    }
}

$accion = $_POST['accion'] ?? null;
$usuario = $_POST['usuario'] ?? null;
$passwd = $_POST['passwd'] ?? null;
$contexto = $_POST['contexto'] ?? null;
$perfil = $_POST['perfil'] ?? null;

$authService = new AuthService();

$usuarioDto = new UsuariosDTO();
$usuarioDto->setUsuario($usuario);
$usuarioDto->setPasswd($passwd);

switch ($accion) {
    case 'login':
        echo $authService->login($usuarioDto, $contexto);
        break;
        
    case 'selectPerfilesSistema':
        echo $authService->selectPerfilesSistema();
        break;
    
    case 'selectPerfilSistema':
        echo $authService->selectPerfilSistema($perfil);
        break;

    case 'limpiarPerfilSistema':
        echo $authService->limpiarPerfilSistema();
        break;

    case 'logout':
        echo $authService->logout();
        break;
    
    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
