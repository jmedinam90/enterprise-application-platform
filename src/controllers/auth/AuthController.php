<?php

namespace app\controllers\auth;

use app\helpers\DaoHelper;
use app\helpers\UtilityHelper;
use app\helpers\SessionHelper;

use app\models\dao\usuarios\UsuariosDAO;
use app\models\dto\usuarios\UsuariosDTO;

use app\models\dao\select\SelectDAO;
use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\models\dao\sistemas\SistemasDAO;
use app\models\dto\sistemas\SistemasDTO;

class AuthController {
    public function __construct() { }

    public static function obtenerIpCliente(): string
    {
        if (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            return $_SERVER['HTTP_X_REAL_IP'];
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function login($usuarioDto, $extraLogin, $contexto = null)
    {
        $claveSistema = $extraLogin['claveSistema'];
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        if ($usuarioDto->getUsuario() === null || trim((string) $usuarioDto->getUsuario()) === '' ||
            $usuarioDto->getPasswd() === null || trim((string) $usuarioDto->getPasswd()) === '') {
            $rspt['msj'] = 'Usuario y contraseña requeridas';
            return $rspt;
        }

        try {
            $bitacoramovimientosCtrl = new BitacoramovimientosController();
            $usuariosDao = new UsuariosDAO();
    
            $loginDto = new UsuariosDTO();
            $loginDto->setUsuario($usuarioDto->getUsuario());
            $loginDto->setHabilitado('S');
            $loginDto->setActivo('S');
    
            $loginDto = $usuariosDao->selectUsuarios($loginDto, null, null, true);
            if ($loginDto === '') {
                throw new \Exception('Usuario no registrado o inhabilitado. <br> Comunicarse a: <br>Departamento de Sistemas en <br>la Subdirección de Tecnologías de la Información');
            }
    
            $UsuariologinDto = $loginDto[0];
            // ====== Validación de bloqueo ======
            if ($UsuariologinDto->getBloqueado() === 'S' && ($UsuariologinDto->getBloqueadoHasta() === '' || $UsuariologinDto->getBloqueadoHasta() === null)) {
                throw new \Exception('Usuario bloqueado, comunicarse con el <br>Departamento de Sistemas en <br>la Subdirección de Tecnologías de la Información');
            }

            if ($UsuariologinDto->getBloqueado() === 'S') {
                $fechaActual = DaoHelper::selectCurrentDateTime();
                if ($fechaActual === '') {
                    throw new \Exception('Error al consultar la hora actual');
                }
    
                if ($UsuariologinDto->getBloqueadoHasta() > $fechaActual) {
                    $fechaNormal = UtilityHelper::formatDateTime($UsuariologinDto->getBloqueadoHasta());
                    throw new \Exception('Cuenta bloqueada hasta: ' . $fechaNormal);
                } else {
                    $UsuariologinDto->setIntentosFallidos(0);
                    $UsuariologinDto->setBloqueado('N');
                    $UsuariologinDto->setBloqueadoHasta(null);
                }
            }

            // ====== Validación de contraseña ======
            if (!password_verify($usuarioDto->getPasswd(), $UsuariologinDto->getPasswd())) {
                $updateDto = new UsuariosDTO();
                $updateDto->setIdUsuario($UsuariologinDto->getIdUsuario());

                $intentos = (int) $UsuariologinDto->getIntentosFallidos() + 1;
                $updateDto->setIntentosFallidos($intentos);

                // Si llega al límite, bloquear 15 minutos
                $bloqueadoHasta = '';
                if ($intentos >= 3) {
                    $fechaActual = DaoHelper::selectCurrentDateTime();
                    if ($fechaActual === '') {
                        throw new \Exception('Error al consultar la hora actual');
                    }

                    $bloqueadoHasta = date('Y-m-d H:i:s', strtotime($fechaActual . ' +15 minutes'));
                    $updateDto->setBloqueado('S');
                    $updateDto->setBloqueadoHasta($bloqueadoHasta);
                } else {
                    $updateDto->setBloqueadoHasta($UsuariologinDto->getBloqueadoHasta());
                }

                $updateDto = $usuariosDao->updateUsuarios($updateDto);
                if ($updateDto === '') {
                    throw new \Exception('Error al actualizar intentos del usuario');
                }

                if ($intentos >= 3) {
                    $fechaNormal = UtilityHelper::formatDateTime($bloqueadoHasta);
                    throw new \Exception('Cuenta bloqueada hasta: ' . $fechaNormal);
                }

                throw new \Exception('Cuenta o contraseña incorrecta,<br> Intentos: ' . $updateDto[0]->getIntentosFallidos() . ' - 3');
            }

            // ====== Obtener perfiles del usuario sobre el sistema requerido ======
            $selectDao = new SelectDAO();

            $params['fields'] = 'p.idPerfil, p.idSistema, p.nombrePerfil, p.descripcion';
            $params['tables'] = 'sistemas s
                INNER JOIN perfiles p ON p.idSistema = s.idSistema AND p.activo = "S"
                INNER JOIN usuarios_perfiles up ON up.idPerfil = p.idPerfil AND up.activo = "S"';
            $params['conditions'] = 's.claveSistema = :claveSistema AND up.idUsuario = :idUsuario';
            $params['orders'] = '';
            $params['bindings'] = [
                ':claveSistema' => ['value' => $claveSistema, 'type' => \PDO::PARAM_STR],
                ':idUsuario' => ['value' => (int) $UsuariologinDto->getIdUsuario(), 'type' => \PDO::PARAM_INT]
            ];
            
            $rsptPerfiles = $selectDao->selectDAO($params);
            if ($rsptPerfiles['status'] !== 'success' || (int) $rsptPerfiles['totalCount'] <= 0) {
                throw new \Exception('No cuenta con permisos para tener acceso al sistema');
            }

            $perfiles = $rsptPerfiles['data'];

            $perfilActivo = null;

            if (count($perfiles) === 1) {
                $perfilActivo = $perfiles[0];
            }

            // ====== Obtener datos del empleado ======
            $params['fields'] = 'de.cveServidorp, a.nombreAdscripcion, a.nomenclatura, 
                p.nombre, p.paterno, p.materno, p.sexo, p.correo, p.telefono, p.curp, p.rfc';
            $params['tables'] = 'datos_empleados de
                    INNER JOIN adscripciones a ON a.idAdscripcion = de.idAdscripcion AND a.activo = "S"
                    INNER JOIN personas p ON p.idPersona = de.idPersona AND p.activo = "S"';
            $params['conditions'] = 'de.activo = "S" AND de.idPersona = :idPersona';
            $params['orders'] = '';
            $params['bindings'] = [':idPersona' => ['value' => (int) $UsuariologinDto->getIdPersona(), 'type' => \PDO::PARAM_INT]];

            $rsptEmpleado = $selectDao->selectDAO($params);
            if ($rsptEmpleado['status'] !== 'success' || (int) $rsptEmpleado['totalCount'] <= 0) {
                throw new \Exception('No cuenta con datos de adscripcion para tener acceso al sistema');
            }

            $persona = $rsptEmpleado['data'][0];

            $empleado['cveServidorp'] = $rsptEmpleado['data'][0]['cveServidorp'];
            unset($persona['cveServidorp']);
            
            $empleado['nombreAdscripcion'] = $rsptEmpleado['data'][0]['nombreAdscripcion'];
            unset($persona['nombreAdscripcion']);
            
            $empleado['nomenclatura'] = $rsptEmpleado['data'][0]['nomenclatura'];
            unset($persona['nomenclatura']);
            
            if ($claveSistema === 'EAP') {
                $data['ipOrigen'] = $this->obtenerIpCliente();
            } else {
                $data['ipOrigen'] = $extraLogin['ipOrigen'];
            }
            
            $extra['ipOrigen'] = $data['ipOrigen'];
            $extra['table'] = 'usuarios';
            $extra['id'] = $loginDto[0]->getIdUsuario();
            
            // ====== Reset de intentos si entra correcto ======
            $resetDto = new UsuariosDTO();
            $resetDto->setIdUsuario($UsuariologinDto->getIdUsuario());
            $resetDto->setUltimoLogin(date('Y-m-d H:i:s'));
            $resetDto->setIntentosFallidos(0);
            $resetDto->setBloqueado('N');
            $resetDto->setBloqueadoHasta(null);

            $resetDto = $usuariosDao->updateUsuarios($resetDto);
            if ((int) $UsuariologinDto->getIntentosFallidos() > 0 || ($UsuariologinDto->getBloqueadoHasta() !== '' && $usuarioDto->getBloqueadoHasta() !== null)) {
                if ($resetDto === '') {
                    throw new \Exception('Error al resetear intentos del usuario, <br> Contacte al administrador, o vuelva a intentar más tarde');
                }
                $bitacoramovimientosCtrl->agregarBitacora(1, 'success', 'INICIO DE SESIÓN', 'JSON', $resetDto, $loginDto, $extra);
            } else {
                if ($resetDto === '') {
                    throw new \Exception('Error al registrar el login, <br> Contacte al administrador, o vuelva a intentar más tarde');
                }
                $bitacoramovimientosCtrl->agregarBitacora(1, 'success', 'INICIO DE SESIÓN', 'JSON', $loginDto, null, $extra);
            }

            $sistemasDao = new SistemasDAO();
            $sistemasDto = new SistemasDTO();
            $sistemasDto = $sistemasDao->selectSistemas($sistemasDto);
            $nombreSistema = "";
            for ($i=0; $i < count($sistemasDto); $i++) { 
                if ($sistemasDto[$i]->getClaveSistema() === $claveSistema) {
                    $nombreSistema = $sistemasDto[$i]->getNombreSistema();
                }
            }

            $data['user'] = $persona;
            $data['user']['idUsuario'] = $UsuariologinDto->getIdUsuario();
            $data['user']['usuario'] = $UsuariologinDto->getUsuario();
            $data['user']['perfiles'] = $perfiles;
            $data['user']['perfilActivo'] = $perfilActivo;
            $data['user']['empleado'] = $empleado;

            $data['system']['claveSistema'] = $claveSistema;
            $data['system']['nombreSistema'] = $nombreSistema;
            
            $rspt['status'] = 'success';
            if ($claveSistema === 'EAP') {
                $data['system']['contexto'] = $contexto;

                SessionHelper::setUserSession($data);

                $rspt['msj'] = 'Inicio de sesión correcto';
                $rspt['data'] = null;
            } else {
                $rspt['msj'] = 'Autenticación Exitosa';
                $rspt['data'] = $data;
            }
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectPerfilesSistema() {
        SessionHelper::isLogged();
        
        $perfiles = [];

        if (count($_SESSION['user']['perfiles']) > 1) {
            $_SESSION['user']['perfilActivo'] = null;
        }
        
        if (isset($_SESSION['user']['perfilActivo']['nombrePerfil'])) {
            $perfiles[] = $_SESSION['user']['perfilActivo']['nombrePerfil'];
        } else {
            for ($i = 0; $i < count($_SESSION['user']['perfiles']); $i++) {
                $perfiles[] = $_SESSION['user']['perfiles'][$i]['nombrePerfil'];
            }
        }

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $perfiles;
        $rspt['totalCount'] = count($perfiles);
        $rspt['perfilActivo'] = isset($_SESSION['user']['perfilActivo']['nombrePerfil']);
        
        return $rspt;
    }
    
    public function selectPerfilSistema($perfil) {
        SessionHelper::isLogged();
        $rspt = ['status' => 'error', 'msj' => 'Perfil no encontrado', 'data' => null];

        if (trim($perfil) === '') {
            $rspt['msj'] = 'Perfil no válido';
            return $rspt;
        }

        $perfiles = $_SESSION['user']['perfiles'] ?? [];

        for ($i = 0; $i < count($perfiles); $i++) {
            if ($perfiles[$i]['nombrePerfil'] === $perfil) {
                $_SESSION['user']['perfilActivo'] = $perfiles[$i];

                $rspt['status'] = 'success';
                $rspt['msj'] = 'Perfil seleccionado correctamente';
                $rspt['data'] = ['nombrePerfil' => $perfiles[$i]['nombrePerfil']];

                return $rspt;
            }
        }
        
        return $rspt;
    }

    public function limpiarPerfilSistema()
    {
        SessionHelper::isLogged();

        unset($_SESSION['user']['perfilActivo']);
        unset($_SESSION['user']['menus']);
        unset($_SESSION['user']['vistas']);
        unset($_SESSION['user']['permisos']);

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Perfil limpiado correctamente';
        $rspt['data'] = null;
        
        return $rspt;
    }

    public function logout()
    {
        $rspt = ['status' => 'error', 'msj' => '', 'redirect' => null];
        try {
            $redireccion = 'login.php';

            $bitacoramovimientosCtrl = new BitacoramovimientosController();
            $bitacoramovimientosCtrl->agregarBitacora(2, 'success', 'CERRAR SESIÓN', 'TEXTO', 'Usuario salio del sistema', null, null, true);

            SessionHelper::destroySession();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Sesión cerrada correctamente';
            $rspt['redirect'] = $redireccion;
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }
    
        return $rspt;
    }
}