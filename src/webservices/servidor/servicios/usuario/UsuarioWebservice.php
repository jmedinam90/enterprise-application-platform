<?php

namespace app\webservices\servidor\servicios\usuario;

use app\webservices\servidor\api\core\Request;
use app\webservices\servidor\api\core\Response;

use app\models\dto\usuarios\UsuariosDTO;
use app\controllers\usuarios\UsuariosController;

class UsuarioWebservice
{
    // Información de la petición HTTP.
    private Request $dataRequest;

    public function __construct(Request $dataRequest)
    {
        $this->dataRequest = $dataRequest;
    }

    private function guardarPerfil($perfil, $claveSistema)
    {
        $usuariosCtrl = new UsuariosController();
        return $usuariosCtrl->guardarPerfil($perfil, $claveSistema);
    }

    private function cambiarPasswd($perfil, $claveSistema)
    {
        $usuariosCtrl = new UsuariosController();
        return $usuariosCtrl->cambiarPasswd($perfil, $claveSistema);
    }

    // Punto de entrada del servicio.
    public function request()
    {
        $body = $this->dataRequest->getBody();

        $accion = $body['accion'] ?? null;
        $idUsuario = $body["idUsuario"] ?? null;
        $usuario = $body['usuario'] ?? null;
        $telefono = $body['telefono'] ?? null;
        $correo = $body['correo'] ?? null;
        $passwd = $body['passwd'] ?? null;
        $claveSistema = $body['claveSistema'] ?? null;
        $ipOrigen = $body["ipOrigen"] ?? null;

        $usuarioDto = new UsuariosDTO();
        $usuarioDto->setUsuario($usuario);
        $usuarioDto->setPasswd($passwd);

        switch ($accion) {
            case 'guardarPerfil':
                $perfil["idUsuario"] = $idUsuario;
                $perfil["ipOrigen"] = $ipOrigen;
                $perfil["telefono"] = $telefono;
                $perfil["correo"] = $correo;

                $resultado = $this->guardarPerfil($perfil, $claveSistema);

                Response::json(200, $resultado['status'], $resultado['msj'], $resultado['data']);
                break;

            case 'cambiarPasswd':
                $perfil["idUsuario"] = $idUsuario;
                $perfil["ipOrigen"] = $ipOrigen;
                $perfil["passwd"] = $passwd;

                $resultado = $this->cambiarPasswd($perfil, $claveSistema);

                Response::json(200, $resultado['status'], $resultado['msj'], $resultado['data']);
                break;

            default:
                Response::json(400, 'error', 'Petición no definida.', null);
                break;
        }
    }
}
