<?php

namespace app\controllers\usuarios;

use app\helpers\ControllerHelper;
use app\helpers\UtilityHelper;
use app\helpers\ValidationHelper;
use app\helpers\SessionHelper;

use app\config\database\DatabaseConnection;
use app\models\dao\select\SelectDAO;

use app\models\dao\usuarios\UsuariosDAO;
use app\models\dto\usuarios\UsuariosDTO;

use app\models\dao\personas\PersonasDAO;
use app\models\dto\personas\PersonasDTO;

use app\models\dao\datosempleados\DatosempleadosDAO;
use app\models\dto\datosempleados\DatosempleadosDTO;

use app\models\dao\usuariosperfiles\UsuariosperfilesDAO;
use app\models\dto\usuariosperfiles\UsuariosperfilesDTO;

use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\logger\Logger;

class UsuariosController
{
    public function __construct() { }

    public function validateUsuarios($usuariosDto)
    {
        $msj = '';

        if ($usuariosDto->getIdUsuario() !== null && trim((string) $usuariosDto->getIdUsuario()) !== '') {
            if (!ValidationHelper::isInt($usuariosDto->getIdUsuario()) || (int) $usuariosDto->getIdUsuario() <= 0) {
                $msj .= 'El idUsuario no es válido<br>';
            } else {
                $usuariosDto->setIdUsuario((int) $usuariosDto->getIdUsuario());
            }
        }

        if ($usuariosDto->getIdPersona() !== null && trim((string) $usuariosDto->getIdPersona()) !== '') {
            if (!ValidationHelper::isInt($usuariosDto->getIdPersona()) || (int) $usuariosDto->getIdPersona() <= 0) {
                $msj .= 'El idPersona no es válido<br>';
            } else {
                $usuariosDto->setIdPersona((int) $usuariosDto->getIdPersona());
            }
        }

        $usuario = trim((string) $usuariosDto->getUsuario());
        if ($usuario !== '') {
            if (!ValidationHelper::isText($usuario)) {
                $msj .= 'El usuario no es válido<br>';
            } else {
                $usuariosDto->setUsuario($usuario);
            }
        }

        $passwd = trim((string) $usuariosDto->getPasswd());
        if ($passwd !== '') {
            // if (!ValidationHelper::isText($passwd)) {
            //     $msj .= "El passwd no es válido<br>";
            // } else {
            $usuariosDto->setPasswd($passwd);
            // }
        }

        if ($usuariosDto->getIntentosFallidos() !== null && trim((string) $usuariosDto->getIntentosFallidos()) !== '') {
            if (!ValidationHelper::isInt($usuariosDto->getIntentosFallidos()) || (int) $usuariosDto->getIntentosFallidos() <= 0) {
                $msj .= 'El intentosFallidos no es válido<br>';
            } else {
                $usuariosDto->setIntentosFallidos((int) $usuariosDto->getIntentosFallidos());
            }
        }

        $bloqueado = trim((string) $usuariosDto->getBloqueado());
        if ($bloqueado !== '') {
            if (!ValidationHelper::isText($bloqueado)) {
                $msj .= 'El bloqueado no es válido<br>';
            } else {
                $usuariosDto->setBloqueado($bloqueado);
            }
        }

        if ($usuariosDto->getBloqueadoHasta() !== null && trim((string) $usuariosDto->getBloqueadoHasta()) !== '') {
            $usuariosDto->setBloqueadoHasta(trim((string) $usuariosDto->getBloqueadoHasta()));
            if (!ValidationHelper::isDateTime($usuariosDto->getBloqueadoHasta())) {
                $msj .= 'El bloqueadoHasta no es válido<br>';
            }
        }

        if ($usuariosDto->getUltimoLogin() !== null && trim((string) $usuariosDto->getUltimoLogin()) !== '') {
            $usuariosDto->setUltimoLogin(trim((string) $usuariosDto->getUltimoLogin()));
            if (!ValidationHelper::isDateTime($usuariosDto->getUltimoLogin())) {
                $msj .= 'El ultimoLogin no es válido<br>';
            }
        }

        $habilitado = trim((string) $usuariosDto->getHabilitado());
        if ($habilitado !== '') {
            if (!ValidationHelper::isText($habilitado)) {
                $msj .= 'El habilitado no es válido<br>';
            } else {
                $usuariosDto->setHabilitado($habilitado);
            }
        }

        if ($usuariosDto->getActivo() !== null && trim((string) $usuariosDto->getActivo()) !== '') {
            $usuariosDto->setActivo(strtoupper(trim((string) $usuariosDto->getActivo())));
            if ($usuariosDto->getActivo() !== 'S' && $usuariosDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $usuariosDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertUsuarios($usuariosDto, $persona, $connect = null)
    {
        $logger = new Logger('usuarios');
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        $logger->log('===== INICIO DE LA INSERCION DE USUARIOS =====');
        $logger->log('Datos de entrada usuario ' . print_r($usuariosDto, true));
        $logger->log('Datos de entrada persona ' . print_r($persona, true));

        try {
            $logger->log('1. VALIDAR DATOS BASE');
            $msj = '';

            if (trim((string)($persona['nombre'] ?? '')) === '') {
                $msj .= '- El nombre es requerido<br>';
            }

            if (trim((string)($persona['paterno'] ?? '')) === '') {
                $msj .= '- El apellido paterno es requerido<br>';
            }

            if (trim((string)($persona['materno'] ?? '')) === '') {
                $msj .= '- El apellido materno es requerido<br>';
            }

            if (trim((string)($persona['sexo'] ?? '')) === '') {
                $msj .= '- El sexo es requerido<br>';
            }

            if (trim((string)($persona['idAdscripcion'] ?? '')) === '' || (int)$persona['idAdscripcion'] <= 0) {
                $msj .= '- La adscripción es requerida<br>';
            }

            if (trim((string)$usuariosDto->getUsuario()) === '') {
                $msj .= '- El usuario es requerido<br>';
            }

            if (trim((string)$usuariosDto->getPasswd()) === '') {
                $msj .= '- La contraseña es requerida<br>';
            }

            if (!isset($persona['perfiles']) || !is_array($persona['perfiles']) || count($persona['perfiles']) === 0) {
                $msj .= 'Debe asignar al menos un perfil al usuario';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }
            
            $logger->log('Datos base correctos');

            $logger->log('2. VALIDAR DTO USUARIO');
            $usuariosDto = $this->validateUsuarios($usuariosDto);
            if (is_array($usuariosDto) && $usuariosDto['status'] === 'error') {
                throw new \Exception($usuariosDto['msj']);
            }
            $logger->log('DTO usuario correcto');

            $logger->log('3. VALIDAR QUE USUARIO NO EXISTA');
            if ($this->existeUsuario($usuariosDto->getUsuario())) {
                throw new \Exception('El usuario ya se encuentra registrado');
            }
            $logger->log('Usuario no existe en base de datos');

            $logger->log('4. INSERCION PERSONA');
            $personasDto = new PersonasDTO();
            $personasDto->setNombre($persona['nombre']);
            $personasDto->setPaterno($persona['paterno']);
            $personasDto->setMaterno($persona['materno']);
            $personasDto->setCurp($persona['curp'] ?? null);
            $personasDto->setRfc($persona['rfc'] ?? null);
            $personasDto->setSexo($persona['sexo']);

            $fechaNacimiento = $persona['fechaNacimiento'] ?? null;
            $fechaNacimiento = ($fechaNacimiento !== '' && $fechaNacimiento !== null)
                ? UtilityHelper::formatDateDB($fechaNacimiento)
                : null;

            $personasDto->setFechaNacimiento($fechaNacimiento);
            $personasDto->setCorreo($persona['correo'] ?? null);
            $personasDto->setTelefono($persona['telefono'] ?? null);
            $personasDto->setOrigenSistemas($persona['origenSistemas'] ?? 'S');
            $personasDto->setActivo('S');
            $logger->log('DTO Persona generado ' . print_r($personasDto, true));

            # COMIENZA LA TRANSACCION
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();
            
            $personasDao = new PersonasDAO();
            $personasDto = $personasDao->insertPersonas($personasDto, $connect);
            if ($personasDto === '') {
                throw new \Exception('No se pudo registrar la persona ');
            }

            $idPersona = (int) $personasDto[0]->getIdPersona();
            $logger->log('idPersona generado: ' . $idPersona);

            $logger->log('5. INSERCION EMPLEADO');
            $empleadoDto = new DatosempleadosDTO();
            $empleadoDto->setIdPersona($idPersona);
            $empleadoDto->setIdAdscripcion($persona['idAdscripcion']);
            $empleadoDto->setCveServidorp($persona['cveServidorp'] ?? null);
            $empleadoDto->setActivo('S');
            $logger->log('DTO Empleado generado ' . print_r($empleadoDto, true));

            $empleadoDao = new DatosempleadosDAO();
            $empleadoDto = $empleadoDao->insertDatosempleados($empleadoDto, $connect);
            if ($empleadoDto === '') {
                throw new \Exception('No se pudo registrar la datos del empleo');
            }

            $logger->log('idEmpleado generado: ' . ($empleadoDto[0]->getIdEmpleado() ?? null));

            $logger->log('6. INSERCION USUARIO');
            $passwordPlano = $usuariosDto->getPasswd();
            $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                throw new \Exception('No se pudo generar la contraseña segura');
            }

            $usuariosDto->setIdPersona($idPersona);
            $usuariosDto->setPasswd($passwordHash);
            $usuariosDto->setActivo('S');
            $logger->log('DTO Usuario generado ' . print_r($usuariosDto, true));
            
            $usuariosDao = new UsuariosDAO();
            $usuariosDto = $usuariosDao->insertUsuarios($usuariosDto, $connect);
            if ($usuariosDto === '') {
                throw new \Exception('No se pudo registrar el usuario');
            }

            $idUsuario = (int) $usuariosDto[0]->getIdUsuario();
            $logger->log('idUsuario generado: ' . $idUsuario);

            $logger->log('7. SINCRONIZAR PERFILES DEL USUARIO');
            $perfiles = $persona['perfiles'];

            $rsptPerfiles = $this->sincronizarPerfilesUsuario($idUsuario, $perfiles, $connect);
            if (!$rsptPerfiles) {
                throw new \Exception('Termino la sincronización del Perfil erroneamente');
            }
            $logger->log('Perfiles asignados correctamente');

            $logger->log('8. GUARDADO EN BITACORA');
            $extra['persona'] = $this->dataToArray($personasDto);
            $extra['datos_empleado'] = $this->dataToArray($empleadoDto);

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(8, 'success', 'ALTA DE USUARIO', 'JSON', $usuariosDto, null, $extra, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }
            $logger->log('Bitacora insertada correctamente');

            ##### 9. CONFIRMAR TRANSACCIÓN
            $connect->commit();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Usuario registrado correctamente';
            $rspt['data'] = ['idPersona' => $idPersona, 'idUsuario' => $idUsuario];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();

            $logger->error($rspt['msj']);
        }

        $logger->log('Respuesta: ' . print_r($rspt, true));
        $logger->log('===== FIN DE LA INSERCION DE USUARIOS =====');
        $logger->lineBreak();

        return $rspt;
    }

    public function selectUsuarios($usuariosDto, $connect = null, $opts = [])
    {
        $usuariosDto = $this->validateUsuarios($usuariosDto);
        if (is_array($usuariosDto) && $usuariosDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $usuariosDto['msj'], 'data' => null];
        }

        $usuariosDao = new UsuariosDAO();
        $usuariosDto = $usuariosDao->selectUsuarios($usuariosDto, $connect, $opts);

        if ($usuariosDto === '') {
            return ['status' => 'error', 'msj' => 'No se encontraron registros', 'data' => null];
        }

        return ['status' => 'success', 'msj' => 'Consulta exitosa', 'data' => $this->dataToArray($usuariosDto), 'totalCount' => \count($usuariosDto)];
    }

    private function normalizarTexto($texto)
    {
        $texto = trim((string)$texto);
        $texto = mb_strtolower($texto, 'UTF-8');

        $texto = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n'],
            $texto
        );

        $texto = preg_replace('/[^a-z\s]/', '', $texto);
        $texto = preg_replace('/\s+/', ' ', $texto);

        return $texto;
    }

    private function existeUsuario($usuario)
    {
        $selectDao = new SelectDAO();

        $params = [];

        $params['fields'] = 'u.idUsuario';
        $params['tables'] = 'usuarios u';
        $params['conditions'] = 'u.usuario = :usuario';
        $params['orders'] = '';
        $params['bindings'] = [':usuario' => ['value' => $usuario, 'type' => \PDO::PARAM_STR]];

        $rspt = $selectDao->selectDAO($params);

        return isset($rspt['data']) && is_array($rspt['data']) && count($rspt['data']) > 0;
    }

    public function generarUsuario($params)
    {
        $nombre = $this->normalizarTexto($params['nombre'] ?? '');
        $paterno = $this->normalizarTexto($params['paterno'] ?? '');
        $materno = $this->normalizarTexto($params['materno'] ?? '');

        if (strlen($nombre) < 3 || strlen($paterno) < 3 || strlen($materno) < 3) {
            return ['status' => 'error', 'msj' => 'Nombre, apellido paterno y apellido materno son requeridos'];
        }

        $partesNombre = explode(' ', $nombre);

        $primerNombre = $partesNombre[0];
        $segundaInicial = isset($partesNombre[1]) ? substr($partesNombre[1], 0, 1) : '';
        $inicialMaterno = $materno !== '' ? substr($materno, 0, 1) : '';

        $candidatos = [];

        $candidatos[] = $primerNombre . '.' . $paterno;

        if ($segundaInicial !== '') {
            $candidatos[] = $primerNombre . $segundaInicial . '.' . $paterno;
        }

        if ($inicialMaterno !== '') {
            $candidatos[] = $primerNombre . '.' . $paterno . $inicialMaterno;
        }

        if ($segundaInicial !== '' && $inicialMaterno !== '') {
            $candidatos[] = $primerNombre . $segundaInicial . '.' . $paterno . $inicialMaterno;
        }

        if ($materno !== '') {
            $candidatos[] = $primerNombre . '.' . $paterno . $materno;
        }

        $candidatos = array_unique($candidatos);

        foreach ($candidatos as $usuario) {
            if (!$this->existeUsuario($usuario)) {
                return ['status' => 'success', 'usuario' => $usuario, 'candidatos' => $candidatos];
            }
        }

        return ['status' => 'error', 'msj' => 'No se encontró un usuario disponible sin numeración', 'candidatos' => $candidatos];
    }

    public function validarUsuario($param)
    {
        $usuario = trim((string) $param['usuario']);

        if ($usuario === '' || strlen($usuario) < 5) {
            return ['status' => 'error', 'message' => 'Usuario inválido', 'existe' => false];
        }

        return ['status' => 'success', 'existe' => $this->existeUsuario($usuario)];
    }

    public function sincronizarPerfilesUsuario($idUsuario, $perfiles, $connect)
    {
        $usuariosPerfilesDao = new UsuariosperfilesDAO();
        $logger = new Logger('sincronizacion_perfiles');
        $logger->log(' ===== INICIO SINCRONIZACION PERFILES USUARIO [' . $idUsuario . '] =====');
        $id = $idUsuario;
        $logger->log('[' . $id .  '] - Perfiles recibidos: ' . print_r($perfiles, true));
        if ((int) $idUsuario <= 0) {
            $logger->error('[' . $id .  '] - El idUsuario es requerido para asignar perfiles');
            throw new \Exception('El idUsuario es requerido para asignar perfiles');
        }
        
        if (!is_array($perfiles)) {
            $logger->error('[' . $id .  '] - Los perfiles del usuario tienen un formato inválido');
            throw new \Exception('Los perfiles del usuario tienen un formato inválido');
        }

        ##### 1. Consultar perfiles actuales del usuario,
        ##### IMPORTANTE: Se obtienen activos e inactivos
        $logger->log('[' . $id .  '] - CONSULTAR PERFILES REGISTRADOS');
        $perfilesActuales = new UsuariosperfilesDTO();
        $perfilesActuales->setIdUsuario($idUsuario);
        $perfilesActuales = $usuariosPerfilesDao->selectUsuariosperfiles($perfilesActuales, $connect);
        $logger->log('[' . $id .  '] - Perfiles consultados: ' . print_r($perfilesActuales, true));

        ##### 2. Insertar o reactivar perfiles enviados
        $logger->log('[' . $id .  '] - REGISTRAR PERFILES');
        for ($i = 0; $i < count($perfiles); $i++) {
            $existe = false;
            if ($perfilesActuales !== '') {
                for ($j = 0; $j < count($perfilesActuales); $j++) {
                    if ((int) $perfiles[$i]['idPerfil'] === (int) $perfilesActuales[$j]->getIdPerfil()) {
                        $logger->log('[' . $id .  '] - Existe el perfil para el usuario, idPerfil: ' . $perfilesActuales[$j]->getIdPerfil());
                        $existe = true;
                    }
                    
                    if ($existe && $perfilesActuales[$j]->getActivo() === 'N') {
                        $logger->log('[' . $id .  '] - Se activa el perfil, idPerfil: ' . $perfilesActuales[$j]->getIdPerfil());
                        $updateDto = new UsuariosperfilesDTO();
                        $updateDto->setIdUsuarioPerfil($perfilesActuales[$j]->getIdUsuarioPerfil());
                        $updateDto->setActivo('S');
                        $updateDto = $usuariosPerfilesDao->updateUsuariosperfiles($updateDto, $connect);
                        if ($updateDto === '') {
                            $logger->error('[' . $id .  '] - No se pudo actualizar el perfil correctamente, idPerfil: ' . $perfiles[$i]['idPerfil']);
                            throw new \Exception('No se pudo insertar el perfil correctamente');
                        }
    
                        $logger->error('[' . $id .  '] - Perfil registrado correctamente, idPerfil: ' . $perfiles[$i]['idPerfil']);
                        break;
                    }
                }
            }

            if (!$existe) {
                $logger->log('[' . $id .  '] - No se encuentra registrado el perfil, se registra idPerfil: ' . $perfiles[$i]['idPerfil']);
                $insertDto = new UsuariosperfilesDTO();
                $insertDto->setIdUsuario($idUsuario);
                $insertDto->setIdPerfil($perfiles[$i]['idPerfil']);
                $insertDto->setActivo('S');
                $insertDto = $usuariosPerfilesDao->insertUsuariosperfiles($insertDto, $connect);
                if ($insertDto === '') {
                    $logger->error('[' . $id .  '] - No se pudo insertar el perfil correctamente, idPerfil: ' . $perfiles[$i]['idPerfil']);
                    throw new \Exception('No se pudo insertar el perfil correctamente');
                }
            }
        }

        ##### 3. Inactivar perfiles que ya no vienen
        $logger->log('[' . $id .  '] - DESACTIVAR PERFILES');
        if ($perfilesActuales !== '') {
            for ($i = 0; $i < count($perfilesActuales); $i++) {
    
                $idPerfilActual = (int) $perfilesActuales[$i]->getIdPerfil();
                $existe = false;
    
                for ($j = 0; $j < count($perfiles); $j++) {
                    if ($idPerfilActual === (int) $perfiles[$j]['idPerfil']) {
                        $existe = true;
                        break;
                    }
                }
    
                if (!$existe && $perfilesActuales[$i]->getActivo() === 'S') {
                    $logger->log('[' . $id .  '] - Se inactiva perfil, idPerfil: ' . $idPerfilActual);
    
                    $deleteDto = new UsuariosperfilesDTO();
                    $deleteDto->setIdUsuarioPerfil($perfilesActuales[$i]->getIdUsuarioPerfil());
                    $deleteDto->setActivo('N');
    
                    $deleteDto = $usuariosPerfilesDao->updateUsuariosperfiles($deleteDto, $connect);
                    if ($deleteDto === '') {
                        $logger->error('[' . $id .  '] - No se pudo inactivar el perfil correctamente, idPerfil: ' . $idPerfilActual);
                        throw new \Exception('No se pudo inactivar el perfil correctamente');
                    }
                }
            }
        } else {
            $logger->log('[' . $id .  '] - No cuenta con registros previos, solo insercion');
        }

        $logger->log('===== FIN SINCRONIZACION PERFILES USUARIO [' . $idUsuario . '] =====');
        return true;
    }

    public function mostrarUsuarios($usuariosDto, $connect = null, $opts = [])
    {
        SessionHelper::isLogged();
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        $usuariosDto = $this->validateUsuarios($usuariosDto);
        if (is_array($usuariosDto) && $usuariosDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $usuariosDto['msj'], 'data' => null];
        }

        $params['tables'] = 'usuarios u
            INNER JOIN personas p ON p.idPersona = u.idPersona AND p.activo = "S"
            INNER JOIN datos_empleados de ON de.idPersona = p.idPersona AND de.activo = "S"
            INNER JOIN adscripciones a ON a.idAdscripcion = de.idAdscripcion AND a.activo = "S"';
        $params['conditions'] = 'u.activo = "S"';

        $esRoot = isset($_SESSION['user']['perfiles']) && in_array('ROOT', array_column($_SESSION['user']['perfiles'], 'nombrePerfil'));
        if (!$esRoot) {
            $params['conditions'] .= ' AND u.idUsuario <> 1';
        }
        if (isset($opts['tipoBusqueda'])) {
            if ((int) $opts['tipoBusqueda'] === 1) {
                // Nombre del usuario
                $params['conditions'] .= ' AND CONCAT_WS(" ", p.nombre, p.paterno, p.materno) LIKE :nombres';
                $params['bindings'][':nombres'] = ['value' => '%' . trim($opts['txt']) . '%', 'type' => \PDO::PARAM_STR];
            }
            
            if ((int) $opts['tipoBusqueda'] === 2) {
                // idAdscripcion
                $params['conditions'] .= ' AND de.idAdscripcion = :idAdscripcion';
                $params['bindings'][':idAdscripcion'] = ['value' => (int) $opts['id'], 'type' => \PDO::PARAM_INT];
            }

            if ((int) $opts['tipoBusqueda'] === 3) {
                // numero de empleado
                $params['conditions'] .= ' AND de.cveServidorp LIKE :cveServidorp';
                $params['bindings'][':cveServidorp'] = ['value' => '%' . trim($opts['txt']) . '%', 'type' => \PDO::PARAM_STR];
            }
            
            if ((int) $opts['tipoBusqueda'] === 4) {
                // idSistema
                $params['tables'] .= ' 
                    INNER JOIN usuarios_perfiles up ON up.idUsuario = u.idUsuario AND up.activo = "S"
                    INNER JOIN perfiles pf ON pf.idPerfil = up.idPerfil AND pf.activo = "S"';

                $params['conditions'] .= ' AND pf.idSistema = :idSistema';
                $params['bindings'][':idSistema'] = ['value' => (int) $opts['id'], 'type' => \PDO::PARAM_INT];
            }
        }

        $selectDao = new SelectDAO();

        $params['fields'] = 'COUNT(*) as totalCount';
        $totalUsuarios = $selectDao->selectDAO($params);
        if ($totalUsuarios['status'] !== 'success' || empty($totalUsuarios['data'])) {
            $rspt['msj'] = '(1) - No se encontraron usuarios con el criterio de búsqueda';
            return $rspt;
        } else {
            $totalUsuarios = $totalUsuarios['data'][0]['totalCount'];
        }
        
        $params['fields'] = 'u.idUsuario, u.usuario, u.habilitado,
        CONCAT(p.nombre, " ", p.paterno, " ", p.materno) AS nombreCompleto, 
        de.idAdscripcion, a.nombreAdscripcion';
        $rsptUsuarios = $selectDao->selectDAO($params, null, $opts);
        if ($rsptUsuarios['status'] !== 'success' || empty($rsptUsuarios['data'])) {
            $rspt['msj'] = '(2) - No se encontraron usuarios con el criterio de búsqueda';
            return $rspt;
        }

        $paginacion = [];
        if (isset($opts['pagination']) && is_array($opts['pagination'])) {
            $limit = (int) ($opts['pagination']['limit'] ?? 0);
            $offset = (int) ($opts['pagination']['offset'] ?? 0);

            $paginacion['limit'] = $limit;
            $paginacion['offset'] = $offset;
            $paginacion['totalPages'] = ($limit > 0) ? (int) ceil($totalUsuarios / $limit) : 1;
            $paginacion['currentPage'] = ($limit > 0) ? (int) floor($offset / $limit) + 1 : 1;
        }

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $rsptUsuarios['data'];
        $rspt['totalCount'] = (int) $totalUsuarios;
        $rspt['pagination'] = $paginacion;

        return $rspt;
    }

    public function mostrarUsuario($usuariosDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        $usuariosDto = $this->validateUsuarios($usuariosDto);
        if (is_array($usuariosDto) && $usuariosDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $usuariosDto['msj'], 'data' => null];
        }

        $params['fields'] = 'u.idUsuario, u.usuario, u.idPersona, u.habilitado,
                    u.bloqueado, u.bloqueadoHasta, u.ultimoLogin,
                    p.nombre, p.paterno, p.materno, p.curp, p.rfc, p.sexo, 
                    p.fechaNacimiento, p.correo, p.telefono,
	                de.idEmpleado, de.idAdscripcion, de.cveServidorp';
        $params['tables'] = 'usuarios u
                    INNER JOIN personas p ON p.idPersona = u.idPersona AND p.activo = "S"
                    INNER JOIN datos_empleados de ON de.idPersona = p.idPersona AND de.activo = "S"';
        $params['conditions'] = 'u.activo = "S" AND u.idUsuario = :idUsuario';
        $params['bindings'] = [':idUsuario' => ['value' => $usuariosDto->getIdUsuario(), 'type' => \PDO::PARAM_INT]];



        $selectDao = new SelectDAO();
        $rsptUsuario = $selectDao->selectDAO($params, $connect);
        if ($rsptUsuario['status'] !== 'success' || empty($rsptUsuario['data'])) {
            $rspt['msj'] = 'No se encontro la información del usuario';
            return $rspt;
        }

        $perfiles['fields'] = 'up.idPerfil, p.nombrePerfil, p.idSistema, s.nombreSistema, s.claveSistema';
        $perfiles['tables'] = 'usuarios_perfiles up
                    INNER JOIN perfiles p ON p.idPerfil = up.idPerfil AND p.activo = "S"
                    INNER JOIN sistemas s ON s.idSistema = p.idSistema AND s.activo = "S"';
        $perfiles['conditions'] = 'up.activo = "S" AND up.idUsuario = :idUsuario';
        $perfiles['bindings'] = [':idUsuario' => ['value' => $usuariosDto->getIdUsuario(), 'type' => \PDO::PARAM_INT]];
        $rsptPerfiles = $selectDao->selectDAO($perfiles, $connect);
        if ($rsptPerfiles['status'] !== 'success' || empty($rsptPerfiles['data'])) {
            $rspt['msj'] = 'No se encontro la información de los perfiles del usuario';
            return $rspt;
        }
        
        $data = $rsptUsuario['data'];
        $data[0]['fechaNacimiento'] = UtilityHelper::formatDate($data[0]['fechaNacimiento']);
        $data[0]['perfiles'] = $rsptPerfiles['data'];
        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $data;
        $rspt['totalCount'] = count($data);

        return $rspt;
    }

    private function hayCambioPerfilesUsuario($perfilesPrevios, $perfilesNuevos)
    {
        $previos = [];
        $nuevos = [];

        for ($i = 0; $i < count($perfilesPrevios); $i++) {
            $idSistema = (int) $perfilesPrevios[$i]['idSistema'];
            $idPerfil = (int) $perfilesPrevios[$i]['idPerfil'];

            $previos[] = $idSistema . '-' . $idPerfil;
        }

        for ($i = 0; $i < count($perfilesNuevos); $i++) {
            $idSistema = (int) $perfilesNuevos[$i]['idSistema'];
            $idPerfil = (int) $perfilesNuevos[$i]['idPerfil'];

            $nuevos[] = $idSistema . '-' . $idPerfil;
        }

        sort($previos);
        sort($nuevos);

        return $previos !== $nuevos;
    }

    public function updateUsuarios($usuariosDto, $persona, $connect = null)
    {
        $logger = new Logger('usuarios');
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        $id = $usuariosDto->getIdUsuario();
        $logger->log('===== INICIO DE LA ACTUALIZACION DE USUARIOS [idUsuario: ' . $id . '] =====');
        $logger->log('[' . $id . '] - Datos de entrada usuario ' . print_r($usuariosDto, true));
        $logger->log('[' . $id . '] - Datos de entrada persona ' . print_r($persona, true));

        try {
            $logger->log('[' . $id . '] - 1. OBTENER DATOS PREVIOS');
            $usuarioPrev = $this->mostrarUsuario($usuariosDto);
            if ($usuarioPrev['status'] !== 'success') {
                throw new \Exception($usuarioPrev['msj']);
            }

            $logger->log('[' . $id . '] - Datos de usuario encontrados correctamente');

            $logger->log('[' . $id . '] - 2. VALIDAR DATOS BASE ANTES DE ACTUALIZACION');
            $msj = '';
            if (trim((string)($persona['nombre'] ?? '')) === '') {
                $msj .= '- El nombre es requerido<br>';
            }

            if (trim((string)($persona['paterno'] ?? '')) === '') {
                $msj .= '- El apellido paterno es requerido<br>';
            }

            if (trim((string)($persona['materno'] ?? '')) === '') {
                $msj .= '- El apellido materno es requerido<br>';
            }

            if (trim((string)($persona['sexo'] ?? '')) === '') {
                $msj .= '- El sexo es requerido<br>';
            }

            if (trim((string)($persona['idAdscripcion'] ?? '')) === '' || (int)$persona['idAdscripcion'] <= 0) {
                $msj .= '- La adscripción es requerida<br>';
            }

            if (trim((string)$usuariosDto->getUsuario()) === '') {
                $msj .= '- El usuario es requerido<br>';
            }

            if (!isset($persona['perfiles']) || !is_array($persona['perfiles']) || count($persona['perfiles']) === 0) {
                $msj .= 'Debe asignar al menos un perfil al usuario';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }

            $logger->log('[' . $id . '] - Datos de usuario minimos necesarios validados');

            $logger->log('[' . $id . '] - 3. VERIFICAR CAMBIOS DE DATOS');
            $dataPrev = $usuarioPrev['data'][0];

            $logger->log('[' . $id . '] - 3.1. DATOS PERSONA');
            $cambioPersona = false;
            $personaDto = new PersonasDTO();
            if ($dataPrev['nombre'] !== $persona['nombre']) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo nombre de: ' . $dataPrev['nombre'] . ' -> ' . $persona['nombre']);
                $personaDto->setNombre($persona['nombre']);
            }
            if ($dataPrev['paterno'] !== $persona['paterno']) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo paterno de: ' . $dataPrev['paterno'] . ' -> ' . $persona['paterno']);
                $personaDto->setPaterno($persona['paterno']);
            }
            if ($dataPrev['materno'] !== $persona['materno']) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo materno de: ' . $dataPrev['materno'] . ' -> ' . $persona['materno']);
                $personaDto->setMaterno($persona['materno']);
            }
            if (trim((string) $dataPrev['curp'] ?? '') !== trim((string) $persona['curp'] ?? '')) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo curp de: ' . $dataPrev['curp'] . ' -> ' . $persona['curp']);
                $personaDto->setCurp($persona['curp']);
            }
            if (trim((string) $dataPrev['rfc'] ?? '') !== trim((string) $persona['rfc'] ?? '')) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo rfc de: ' . $dataPrev['rfc'] . ' -> ' . $persona['rfc']);
                $personaDto->setRfc($persona['rfc']);
            }
            if ($dataPrev['sexo'] !== $persona['sexo']) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo sexo de: ' . $dataPrev['sexo'] . ' -> ' . $persona['sexo']);
                $personaDto->setSexo($persona['sexo']);
            }
            if (trim((string) $dataPrev['fechaNacimiento'] ?? '') !== trim((string) $persona['fechaNacimiento'] ?? '')) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo fechaNacimiento de: ' . $dataPrev['fechaNacimiento'] . ' -> ' . $persona['fechaNacimiento']);
                $personaDto->setFechaNacimiento($persona['fechaNacimiento']);
            }
            if (trim((string) $dataPrev['correo'] ?? '') !== trim((string) $persona['correo'] ?? '')) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo correo de: ' . $dataPrev['correo'] . ' -> ' . $persona['correo']);
                $personaDto->setCorreo($persona['correo']);
            }
            if (trim((string) $dataPrev['telefono'] ?? '') !== trim((string) $persona['telefono'] ?? '')) {
                $cambioPersona = true;

                $logger->log('[' . $id . '] - Cambio campo telefono de: ' . $dataPrev['telefono'] . ' -> ' . $persona['telefono']);
                $personaDto->setTelefono($persona['telefono']);
            }
            if (!$cambioPersona) {
                $logger->log('[' . $id . '] - Sin cambios en datos persona');
            }

            $logger->log('[' . $id . '] - 3.2. DATOS EMPLEO');
            $cambioEmpleo = false;
            $empleadoDto = new DatosempleadosDTO();
            if ((int) $dataPrev['idAdscripcion'] !== (int) $persona['idAdscripcion']) {
                $cambioEmpleo = true;

                $logger->log('[' . $id . '] - Cambio campo idAdscripcion de: ' . $dataPrev['idAdscripcion'] . ' -> ' . $persona['idAdscripcion']);
                $empleadoDto->setIdAdscripcion($persona['idAdscripcion']);
            }
            if ((int) $dataPrev['cveServidorp'] !== (int) $persona['cveServidorp']) {
                $cambioEmpleo = true;

                $logger->log('[' . $id . '] - Cambio campo cveServidorp de: ' . $dataPrev['cveServidorp'] . ' -> ' . $persona['cveServidorp']);
                $empleadoDto->setCveServidorp($persona['cveServidorp']);
            }
            if (!$cambioEmpleo) {
                $logger->log('[' . $id . '] - Sin cambios en datos empleo');
            }

            $logger->log('[' . $id . '] - 3.3. DATOS USUARIO');
            $cambioUsuario = false;
            $usuarioDto = new UsuariosDTO();
            if ($dataPrev['usuario'] !== $usuariosDto->getUsuario()) {
                $cambioUsuario = true;

                $logger->log('[' . $id . '] - Cambio campo usuario de: ' . $dataPrev['usuario'] . ' -> ' . $usuariosDto->getUsuario());
                $usuarioDto->setUsuario($usuariosDto->getUsuario());
            }
            $usuarioDto->setBloqueadoHasta($dataPrev['bloqueadoHasta']);
            if ($dataPrev['bloqueado'] !== $usuariosDto->getBloqueado()) {
                $cambioUsuario = true;

                $logger->log('[' . $id . '] - Cambio campo bloqueado de: ' . $dataPrev['bloqueado'] . ' -> ' . $usuariosDto->getBloqueado());
                if ($usuariosDto->getBloqueado() === 'N') {
                    // Se reinician los intentosFalidos 0, bloqueadoHasta null
                    $usuarioDto->setIntentosFallidos(0);
                    $usuarioDto->setBloqueadoHasta('');
                }
                $usuarioDto->setBloqueado($usuariosDto->getBloqueado());
            }
            if ($dataPrev['habilitado'] !== $usuariosDto->getHabilitado()) {
                $cambioUsuario = true;

                $logger->log('[' . $id . '] - Cambio campo habilitado de: ' . $dataPrev['habilitado'] . ' -> ' . $usuariosDto->getHabilitado());
                $usuarioDto->setHabilitado($usuariosDto->getHabilitado());
            }

            if (!$cambioUsuario) {
                $logger->log('[' . $id . '] - Sin cambios en datos usuario');
            }

            $logger->log('[' . $id . '] - 3.4. DATOS DE LOS PERFILES');
            $perfilesPrevios = $dataPrev['perfiles'];
            $perfilesNuevos = $persona['perfiles'];
            $cambioPerfiles = $this->hayCambioPerfilesUsuario($perfilesPrevios, $perfilesNuevos);
            if ($cambioPerfiles) {
                $logger->log('[' . $id . '] - Se detectaron cambios en perfiles');
            } else {
                $logger->log('[' . $id . '] - Sin cambios en perfiles');
            }

            if (!$cambioPersona && !$cambioEmpleo && !$cambioUsuario && !$cambioPerfiles) {
                $logger->log('[' . $id . '] - SIN CAMBIOS EN LOS DATOS QUE COMPONEN AL USUARIO, TERMINA FUNCION');
                $rspt['status'] = 'success';
                $rspt['msj'] = 'Usuario actualizado correctamente';
                $rspt['data']['idUsuario'] = $usuariosDto->getIdUsuario();
                
                $logger->log('Respuesta: ' . print_r($rspt, true));
                $logger->log('===== FIN DE LA MODIFICACION DE USUARIOS [' . $id . '] =====');
                $logger->lineBreak();

                return $rspt;
            }

            $logger->log('[' . $id . '] - 4. COMIENZA ACTUALIZACION');
            # COMIENZA LA TRANSACCION
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            if ($cambioPersona) {
                $logger->log('[' . $id . '] - 4.1. ACTUALIZAR PERSONA');
                $personaDto->setIdPersona($dataPrev['idPersona']);
                
                $personasDao = new PersonasDAO();
                $personaDto = $personasDao->updatePersonas($personaDto, $connect);
                if ($personaDto === '') {
                    throw new \Exception('No se pudo actualizar la información personal del usuario');
                }

                $logger->log('[' . $id . '] - Datos de persona actualizado correctamente');
            }

            if ($cambioEmpleo) {
                $logger->log('[' . $id . '] - 4.2. ACTUALIZAR EMPLEO');
                $empleadoDto->setIdEmpleado($dataPrev['idEmpleado']);

                $empleadosDao = new DatosempleadosDAO();
                $empleadoDto = $empleadosDao->updateDatosempleados($empleadoDto, $connect);
                if ($empleadoDto === '') {
                    throw new \Exception('No se pudo actualizar la información de empleado del usuario');
                }

                $logger->log('[' . $id . '] - Datos de empleado actualizado correctamente');
            }

            $usuariosDao = new UsuariosDAO();
            if ($cambioUsuario) {
                $logger->log('[' . $id . '] - 4.3. ACTUALIZAR USUARIOS');
                $usuarioDto->setIdUsuario($dataPrev['idUsuario']);
                $usuarioDto = $usuariosDao->updateUsuarios($usuarioDto, $connect);
                if ($empleadoDto === '') {
                    throw new \Exception('No se pudo actualizar la información del usuario');
                }

                $logger->log('[' . $id . '] - Datos de usuario actualizado correctamente');
            }

            $logger->log('[' . $id . '] - 6. SINCRONIZAR PERFILES');
            $perfiles = $persona['perfiles'];
            $rsptPerfiles = $this->sincronizarPerfilesUsuario($id, $perfiles, $connect);
            if (!$rsptPerfiles) {
                throw new \Exception('Termino la sincronización del Perfil erroneamente');
            }
            $logger->log('[' . $id . '] - Perfiles sincronizados correctamente');

            $logger->log('[' . $id . '] - 7. GUARDADO EN BITACORA');
            $extra['table'] = 'usuarios';
            $extra['id'] = $usuariosDto->getIdUsuario();
            if ($cambioPersona) {
                $extra['extra']['persona'] = $this->dataToArray($personaDto);
            }
            if ($cambioEmpleo) {
                $extra['extra']['datos_empleado'] = $this->dataToArray($empleadoDto);
            }

            $usuarioNuevo = $this->mostrarUsuario($usuariosDto, $connect);
            $dataNuevo = $usuarioNuevo['data'][0];

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(9, 'success', 'MODIFICACIÓN DE USUARIO', 'JSON', $dataNuevo, $dataPrev, $extra, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }
            
            $logger->log('[' . $id . '] - Bitacora insertada correctamente');

            $connect->commit();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Usuario actualizado correctamente';
            $rspt['data'] = ['idPersona' => $dataNuevo['idPersona'], 'idUsuario' => $dataNuevo['idUsuario']];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
            $logger->error($rspt['msj']);
        }

        $logger->log('Respuesta: ' . print_r($rspt, true));
        $logger->log('===== FIN DE LA MODIFICACION DE USUARIOS [' . $id . '] =====');
        $logger->lineBreak();

        return $rspt;
    }

    public function cambiarPasswd($usuariosDto, $claveSistema = "EAP", $connect = null) {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            if ($claveSistema !== "EAP") {
                $usuario = $usuariosDto;
                
                $usuariosDto = new UsuariosDTO();
                $usuariosDto->setIdUsuario($usuario["idUsuario"]);
                $usuariosDto->setPasswd($usuario["passwd"]);
            }
            
            $id = $usuariosDto->getIdUsuario();
        
            $usuariosDao = new UsuariosDAO();
            $usuarioDtoTmp = new UsuariosDTO();
            $usuarioDtoTmp->setIdUsuario($id);
            $usuarioDtoTmp->setActivo('S');
            $usuarioDtoTmp = $usuariosDao->selectUsuarios($usuarioDtoTmp);
            if ($usuarioDtoTmp === '') {
                throw new \Exception('No se encontraron los datos previos para la actualización');
            }
            
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();
            
            $usuariosDto->setBloqueadoHasta($usuarioDtoTmp[0]->getBloqueadoHasta());
            $usuariosDto->setPasswd(password_hash($usuariosDto->getPasswd(), PASSWORD_DEFAULT));
            $usuariosDto = $usuariosDao->updateUsuarios($usuariosDto, $connect);
            if ($usuariosDto === '') {
                throw new \Exception('No se actualizo la contraseña, intente de nuevo');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $extra['table'] = 'usuarios';
            $extra['id'] = $id;
            if ($claveSistema === "EAP") {
                $rsptBitacora = $bitacoraCtrl->agregarBitacora(9, 'success', 'MODIFICACION PASSWORD', 'JSON', $usuariosDto, $usuarioDtoTmp, $extra, true, $connect);
            } else {
                $extra['ipOrigen'] = $usuario["ipOrigen"];
                $extra['idUsuario'] = $usuario["idUsuario"];
                $extra['claveSistema'] = $claveSistema;

                $rsptBitacora = $bitacoraCtrl->agregarBitacora(9, 'success', 'MODIFICACION PASSWORD', 'JSON', $usuariosDto, $usuarioDtoTmp, $extra, false, $connect);
            }

            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();
            $rspt = ['status' => 'success', 'msj' => 'Usuario actalizado correctamente', 'data' => $this->dataToArray($usuariosDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
    
    public function validarPasswd($usuarioDto) {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        
        try {
            $usuariosDao = new UsuariosDAO();
            $usuarioDtoTmp = new UsuariosDTO();
            $usuarioDtoTmp->setIdUsuario($usuarioDto->getIdUsuario());
            $usuarioDtoTmp = $usuariosDao->selectUsuarios($usuarioDtoTmp);
            if ($usuarioDtoTmp === '') {
                throw new \Exception('Error al consultar el usuario');
            }

            if (!password_verify($usuarioDto->getPasswd(), $usuarioDtoTmp[0]->getPasswd())) {
                throw new \Exception('La contraseña actual es incorrecta');
            }

            $rspt = ['status' => 'success', 'msj' => 'Validación exitosa', 'data' => null];
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function mostrarDatos() {
        SessionHelper::isLogged();
        $rspt = ['status' => 'success', 'msj' => 'Consulta Exitosa', 'data' => null];

        $data['nombre'] = $_SESSION['user']['nombre'];
        $data['paterno'] = $_SESSION['user']['paterno'];
        $data['materno'] = $_SESSION['user']['materno'];
        $data['telefono'] = $_SESSION['user']['telefono'];
        $data['correo'] = $_SESSION['user']['correo'];
        $data['cveServidorp'] = $_SESSION['user']['empleado']['cveServidorp'];
        $data['usuario'] = $_SESSION['user']['usuario'];
        
        $rspt['data'] = $data;

        return $rspt;
    }

    public function guardarPerfil($perfil, $claveSistema = 'EAP', $connect = null,)
    {
        if ($claveSistema === 'EAP') {
            SessionHelper::isLogged();
            $perfil['idUsuario'] = $_SESSION['user']['idUsuario'];
        }

        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            $idUsuario = (int) ($perfil['idUsuario'] ?? 0);
            $telefono = trim((string) ($perfil['telefono'] ?? ''));
            $correo = trim((string) ($perfil['correo'] ?? ''));

            // 1. Validar datos
            if ($idUsuario <= 0) {
                throw new \Exception('Usuario no válido');
            }

            if ($telefono === '' && $correo === '') {
                throw new \Exception('Debe ingresar teléfono o correo');
            }

            // 2. Obtener usuario
            $usuariosDao = new UsuariosDAO();
            $usuarioDto = new UsuariosDTO();
            $usuarioDto->setIdUsuario($idUsuario);
            $usuarioDto->setActivo('S');

            $usuarioData = $usuariosDao->selectUsuarios($usuarioDto);

            if ($usuarioData === '') {
                throw new \Exception('No se encontró el usuario a actualizar');
            }

            $idPersona = (int) $usuarioData[0]->getIdPersona();

            if ($idPersona <= 0) {
                throw new \Exception('No se encontró la persona asociada al usuario');
            }

            // 3. Obtener datos anteriores de persona
            $personasDao = new PersonasDAO();
            $personaDto = new PersonasDTO();
            $personaDto->setIdPersona($idPersona);
            $personaDto->setActivo('S');
            $personaPrevDto = $personasDao->selectPersonas($personaDto);
            if ($personaPrevDto === '') {
                throw new \Exception('No se encontró la persona a actualizar');
            }

            $personaAnterior = $this->dataToArray($personaPrevDto);

            // 4. Validar si realmente hay cambios
            $cambioTelefono = $telefono !== '' && $telefono !== ($personaAnterior['telefono'] ?? '');
            $cambioCorreo = $correo !== '' && $correo !== ($personaAnterior['correo'] ?? '');

            if (!$cambioTelefono && !$cambioCorreo) {
                $rspt['status'] = 'success';
                $rspt['msj'] = 'Sin cambios en los datos del perfil';
                $rspt['data'] = ['idUsuario' => $idUsuario];

                return $rspt;
            }

            # COMIENZA LA TRANSACCION
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            // 5. Actualizar persona
            $personaUpdateDto = new PersonasDTO();
            $personaUpdateDto->setIdPersona($idPersona);

            if ($telefono !== '') {
                $personaUpdateDto->setTelefono($telefono);
            }
            if ($correo !== '') {
                $personaUpdateDto->setCorreo($correo);
            }
            $personaUpdateDto = $personasDao->updatePersonas($personaUpdateDto, $connect);
            if ($personaUpdateDto === '') {
                throw new \Exception('No se pudo actualizar la persona');
            }

            // 7. Actualizar sesión si aplica
            if ($claveSistema === 'EAP') {
                $_SESSION['user']['telefono'] = $personaUpdateDto[0]->getTelefono();
                $_SESSION['user']['correo'] = $personaUpdateDto[0]->getCorreo();
            }

            // 8. Registrar bitácora
            $bitacoraCtrl = new BitacoramovimientosController();
            $extra['table'] = 'personas';
            $extra['id'] = $idPersona;

            if ($claveSistema === "EAP") {
                $rsptBitacora = $bitacoraCtrl->agregarBitacora(9, 'success', 'ACTUALIZACIÓN PERFIL', 'JSON', $personaUpdateDto, $personaPrevDto, $extra, true, $connect);
            } else {
                $extra['ipOrigen'] = $perfil["ipOrigen"];
                $extra['idUsuario'] = $perfil["idUsuario"];
                $extra['claveSistema'] = $claveSistema;

                $rsptBitacora = $bitacoraCtrl->agregarBitacora(9, 'success', 'ACTUALIZACIÓN PERFIL', 'JSON', $personaUpdateDto, $personaPrevDto, $extra, false, $connect);
            }

            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();

            // 9. Respuesta
            $rspt['status'] = 'success';
            $rspt['msj'] = 'Perfil actualizado correctamente';
            $rspt['data'] = [
                'idUsuario' => $idUsuario,
                'idPersona' => $idPersona
            ];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }
            
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
