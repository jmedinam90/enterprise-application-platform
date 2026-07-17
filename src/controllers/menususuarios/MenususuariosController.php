<?php

namespace app\controllers\menususuarios;

use app\models\dao\menususuarios\MenususuariosDAO;
use app\models\dto\menususuarios\MenususuariosDTO;

use app\models\dao\permisos\PermisosDAO;
use app\models\dto\permisos\PermisosDTO;

use app\models\dto\menusperfiles\MenusperfilesDTO;
use app\controllers\menusperfiles\MenusperfilesController;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;
use app\helpers\SessionHelper;

use app\models\dao\select\SelectDAO;
use app\config\database\DatabaseConnection;
use app\controllers\bitacoramovimientos\BitacoramovimientosController;

class MenususuariosController
{
    public function __construct() { }

    public function validateMenususuarios($menususuariosDto)
    {
        $msj = '';

        if ($menususuariosDto->getIdMenuUsuario() !== null && trim((string) $menususuariosDto->getIdMenuUsuario()) !== '') {
            if (!ValidationHelper::isInt($menususuariosDto->getIdMenuUsuario()) || (int) $menususuariosDto->getIdMenuUsuario() <= 0) {
                $msj .= 'El idMenuUsuario no es válido<br>';
            } else {
                $menususuariosDto->setIdMenuUsuario((int) $menususuariosDto->getIdMenuUsuario());
            }
        }

        if ($menususuariosDto->getIdUsuario() !== null && trim((string) $menususuariosDto->getIdUsuario()) !== '') {
            if (!ValidationHelper::isInt($menususuariosDto->getIdUsuario()) || (int) $menususuariosDto->getIdUsuario() <= 0) {
                $msj .= 'El idUsuario no es válido<br>';
            } else {
                $menususuariosDto->setIdUsuario((int) $menususuariosDto->getIdUsuario());
            }
        }

        if ($menususuariosDto->getIdMenu() !== null && trim((string) $menususuariosDto->getIdMenu()) !== '') {
            if (!ValidationHelper::isInt($menususuariosDto->getIdMenu()) || (int) $menususuariosDto->getIdMenu() <= 0) {
                $msj .= 'El idMenu no es válido<br>';
            } else {
                $menususuariosDto->setIdMenu((int) $menususuariosDto->getIdMenu());
            }
        }

        if ($menususuariosDto->getCvePermiso() !== null && trim((string) $menususuariosDto->getCvePermiso()) !== '') {
            if (!ValidationHelper::isInt($menususuariosDto->getCvePermiso()) || (int) $menususuariosDto->getCvePermiso() <= 0) {
                $msj .= 'El cvePermiso no es válido<br>';
            } else {
                $menususuariosDto->setCvePermiso((int) $menususuariosDto->getCvePermiso());
            }
        }

        $permitido = trim((string) $menususuariosDto->getPermitido());
        if ($permitido !== '') {
            if (!ValidationHelper::isText($permitido)) {
                $msj .= 'El permitido no es válido<br>';
            } else {
                $menususuariosDto->setPermitido($permitido);
            }
        }

        if ($menususuariosDto->getActivo() !== null && trim((string) $menususuariosDto->getActivo()) !== '') {
            $menususuariosDto->setActivo(strtoupper(trim((string) $menususuariosDto->getActivo())));
            if ($menususuariosDto->getActivo() !== 'S' && $menususuariosDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $menususuariosDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function selectMenususuariosDetalle($menususuarioDto, $connect = null)
    {
        $search['fields'] = 'mu.idMenuUsuario, mu.idUsuario, mu.idPerfil,
                        mu.idMenu, mu.cvePermiso, mu.permitido, mu.activo,
                        m.idMenuPadre, m.titulo, m.vista, m.ruta, m.icono, m.esContenedor,
                        p.insertar AS C, p.consultar AS R, p.actualizar AS U, p.eliminar AS D';

        $search['tables'] = 'menus_usuarios mu
                        INNER JOIN menus m ON m.idMenu = mu.idMenu AND m.activo = "S"
                        INNER JOIN permisos p ON p.cvePermiso = mu.cvePermiso AND p.activo = "S"';

        $search['conditions'] = 'mu.activo = "S"';
        $search['bindings'] = [];

        if ((int) $menususuarioDto->getIdUsuario() > 0) {
            $search['conditions'] .= ' AND mu.idUsuario = :idUsuario';
            $search['bindings'][':idUsuario'] = [
                'value' => (int) $menususuarioDto->getIdUsuario(),
                'type' => \PDO::PARAM_INT
            ];
        }

        if ((int) $menususuarioDto->getIdPerfil() > 0) {
            $search['conditions'] .= ' AND mu.idPerfil = :idPerfil';
            $search['bindings'][':idPerfil'] = [
                'value' => (int) $menususuarioDto->getIdPerfil(),
                'type' => \PDO::PARAM_INT
            ];
        }

        if ((int) $menususuarioDto->getIdMenu() > 0) {
            $search['conditions'] .= ' AND mu.idMenu = :idMenu';
            $search['bindings'][':idMenu'] = [
                'value' => (int) $menususuarioDto->getIdMenu(),
                'type' => \PDO::PARAM_INT
            ];
        }

        $selectDao = new SelectDAO();
        $rspt = $selectDao->selectDAO($search, $connect);

        return ($rspt['status'] === 'success' && (int) $rspt['totalCount'] > 0) ? $rspt['data'] : [];
    }

    public function guardarMenuusuario($menususuariosDto, $permisos, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            $menususuariosDto = $this->validateMenususuarios($menususuariosDto);

            if (is_array($menususuariosDto) && $menususuariosDto['status'] === 'error') {
                throw new \Exception($menususuariosDto['msj']);
            }

            $msj = '';

            if ((int) $menususuariosDto->getIdUsuario() <= 0) {
                $msj .= 'El idUsuario es requerido<br>';
            }

            if ((int) $menususuariosDto->getIdPerfil() <= 0) {
                $msj .= 'El idPerfil es requerido<br>';
            }

            if ((int) $menususuariosDto->getIdMenu() <= 0) {
                $msj .= 'El idMenu es requerido<br>';
            }

            if (trim((string) $menususuariosDto->getPermitido()) === '') {
                $msj .= 'El permitido es requerido<br>';
            }

            if (!is_array($permisos)) {
                $msj .= 'Los permisos son requeridos<br>';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }

            $idUsuario = (int) $menususuariosDto->getIdUsuario();
            $idPerfil = (int) $menususuariosDto->getIdPerfil();
            $idMenu = (int) $menususuariosDto->getIdMenu();

            $permisosActuales = [
                'C' => $permisos['C'],
                'R' => $permisos['R'],
                'U' => $permisos['U'],
                'D' => $permisos['D'],
                'P' => $menususuariosDto->getPermitido()
            ];

            $permisosPerfil = ['C' => 'N', 'R' => 'N', 'U' => 'N', 'D' => 'N', 'P' => 'N'];

            $menusperfilesCtrl = new MenusperfilesController();
            $menusperfilesDto = new MenusperfilesDTO();
            $menusperfilesDto->setIdPerfil($idPerfil);
            $menusperfilesDto->setIdMenu($idMenu);

            $rsptMenusPerfil = $menusperfilesCtrl->selectMenusperfiles($menusperfilesDto, $connect);

            if ($rsptMenusPerfil['status'] === 'success' && (int) $rsptMenusPerfil['totalCount'] > 0) {
                $menuPerfil = $rsptMenusPerfil['data'][0];

                $permisosPerfil = [
                    'C' => $menuPerfil['C'],
                    'R' => $menuPerfil['R'],
                    'U' => $menuPerfil['U'],
                    'D' => $menuPerfil['D'],
                    'P' => ($menuPerfil['C'] === 'S' || $menuPerfil['R'] === 'S') ? 'S' : 'N'
                ];
            }

            $requiereExcepcion =
                $permisosActuales['C'] !== $permisosPerfil['C'] ||
                $permisosActuales['R'] !== $permisosPerfil['R'] ||
                $permisosActuales['U'] !== $permisosPerfil['U'] ||
                $permisosActuales['D'] !== $permisosPerfil['D'] ||
                $permisosActuales['P'] !== $permisosPerfil['P'];

            $menususuariosDao = new MenususuariosDAO();

            $menususuariosDtoTmp = new MenususuariosDTO();
            $menususuariosDtoTmp->setIdUsuario($idUsuario);
            $menususuariosDtoTmp->setIdPerfil($idPerfil);
            $menususuariosDtoTmp->setIdMenu($idMenu);

            $menususuariosDtoAll = $menususuariosDao->selectMenususuarios($menususuariosDtoTmp, $connect);

            $menususuariosDtoTmp->setActivo('S');
            $menususuariosDtoActivo = $menususuariosDao->selectMenususuarios($menususuariosDtoTmp, $connect);

            $bitacoraCtrl = new BitacoramovimientosController();

            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            if (!$requiereExcepcion) {
                if ($menususuariosDtoActivo !== '') {
                    $menuUsuarioPrevio = $this->selectMenususuariosDetalle($menususuariosDtoActivo[0], $connect);

                    $menususuariosDtoUpdate = $menususuariosDtoActivo[0];
                    $menususuariosDtoUpdate->setActivo('N');

                    $menususuariosDtoUpdate = $menususuariosDao->updateMenususuarios($menususuariosDtoUpdate, $connect);

                    if ($menususuariosDtoUpdate === '') {
                        throw new \Exception('No se pudo inactivar la excepción');
                    }

                    $menuUsuarioNuevo = $this->selectMenususuariosDetalle($menususuariosDtoUpdate[0], $connect);

                    $extra = [
                        'table' => 'menus_usuarios',
                        'id' => $menuUsuarioPrevio[0]['idMenuUsuario']
                    ];

                    $rsptBitacora = $bitacoraCtrl->agregarBitacora(
                        17,
                        'success',
                        'INACTIVACIÓN PERMISO COINCIDENCIA CON PERFIL',
                        'JSON',
                        $menuUsuarioNuevo,
                        $menuUsuarioPrevio,
                        $extra,
                        true,
                        $connect
                    );

                    if ($rsptBitacora === '') {
                        throw new \Exception('No se pudo guardar en bitácora');
                    }
                }

                $connect->commit();

                $rspt['status'] = 'success';
                $rspt['msj'] = 'No requiere excepción, se hereda del perfil';

                return $rspt;
            }

            $permisosDao = new PermisosDAO();
            $permisosDto = new PermisosDTO();
            $permisosDto->setInsertar($permisosActuales['C']);
            $permisosDto->setConsultar($permisosActuales['R']);
            $permisosDto->setActualizar($permisosActuales['U']);
            $permisosDto->setEliminar($permisosActuales['D']);
            $permisosDto->setActivo('S');

            if ($menususuariosDtoAll === '') {
                $permisosDto = $permisosDao->insertPermisos($permisosDto, $connect);

                if ($permisosDto === '') {
                    throw new \Exception('No se pudo registrar permisos');
                }

                $menususuariosDto->setCvePermiso($permisosDto[0]->getCvePermiso());
                $menususuariosDto->setActivo('S');
                $menususuariosDto = $menususuariosDao->insertMenususuarios($menususuariosDto, $connect);

                if ($menususuariosDto === '') {
                    throw new \Exception('No se pudo registrar excepción');
                }
                
                $menuUsuarioNuevo = $this->selectMenususuariosDetalle($menususuariosDto[0], $connect);

                $rsptBitacora = $bitacoraCtrl->agregarBitacora(16, 'success', 'ALTA PERMISO USUARIO', 'JSON', $menuUsuarioNuevo, null, null, true, $connect);
            } else {
                $registroUsuario = $menususuariosDtoAll[0];
                $menuUsuarioPrevio = $this->selectMenususuariosDetalle($registroUsuario, $connect);

                $permisosDto->setCvePermiso($registroUsuario->getCvePermiso());

                $permisosDto = $permisosDao->updatePermisos($permisosDto, $connect);

                if ($permisosDto === '') {
                    throw new \Exception('No se pudo actualizar permisos');
                }

                $registroUsuario->setPermitido($menususuariosDto->getPermitido());
                $registroUsuario->setActivo('S');

                $registroUsuario = $menususuariosDao->updateMenususuarios($registroUsuario, $connect);

                if ($registroUsuario === '') {
                    throw new \Exception('No se pudo actualizar excepción');
                }

                $menuUsuarioNuevo = $this->selectMenususuariosDetalle($registroUsuario[0], $connect);

                $extra = [
                    'table' => 'permisos',
                    'id' => $registroUsuario[0]->getCvePermiso()
                ];

                $rsptBitacora = $bitacoraCtrl->agregarBitacora(
                    17,
                    'success',
                    'MODIFICACIÓN PERMISO USUARIO',
                    'JSON',
                    $menuUsuarioNuevo,
                    $menuUsuarioPrevio,
                    $extra,
                    true,
                    $connect
                );
            }

            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitácora');
            }

            $connect->commit();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Permiso de usuario guardado correctamente';
            $rspt['data'] = $menuUsuarioNuevo;
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectMenususuarios($menususuariosDto, $connect = null, $opts = [])
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        $menususuariosDto = $this->validateMenususuarios($menususuariosDto);
        if (is_array($menususuariosDto) && $menususuariosDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $menususuariosDto['msj'], 'data' => null];
        }

        if ((string) $menususuariosDto->getIdPerfil() === '' || (int) $menususuariosDto->getIdPerfil() <= 0) {
            return ['status' => 'error', 'msj' => 'El idPerfil es requerido', 'data' => null];
        }

        if ((string) $menususuariosDto->getIdUsuario() === '' || (int) $menususuariosDto->getIdUsuario() <= 0) {
            return ['status' => 'error', 'msj' => 'El idUsuario es requerido', 'data' => null];
        }

        // 1. MENÚS DEL PERFIL
        $menusperfilesCtrl = new MenusperfilesController();
        $menusperfilesDto = new MenusperfilesDTO();
        $menusperfilesDto->setIdPerfil($menususuariosDto->getIdPerfil());
        $menusperfilesDto->setActivo('S');

        $rsptMenus = $menusperfilesCtrl->selectMenusperfiles($menusperfilesDto, $connect);
        
        if ($rsptMenus['status'] !== 'success' || (int) $rsptMenus['totalCount'] <= 0) {
            return ['status' => 'error', 'msj' => 'No se encontraron los menús del perfil', 'data' => null];
        }

        // 2. EXCEPCIONES ACTIVAS DEL USUARIO
        $menususuariosDao = new MenususuariosDAO();

        $menususuariosDto->setActivo('S');

        $menususuariosDto = $menususuariosDao->selectMenususuarios($menususuariosDto, $connect);

        $menusUsuario = [];

        if ($menususuariosDto !== '') {

            $permisosDao = new PermisosDAO();

            for ($i = 0; $i < count($menususuariosDto); $i++) {

                $menuUsuario = $menususuariosDto[$i];

                $permisosDto = new PermisosDTO();
                $permisosDto->setCvePermiso($menuUsuario->getCvePermiso());
                $permisosDto->setActivo('S');

                $permisosDto = $permisosDao->selectPermisos($permisosDto, $connect);

                if ($permisosDto === '') {
                    continue;
                }

                $menusUsuario[(int) $menuUsuario->getIdMenu()] = [
                    'idMenuUsuario' => $menuUsuario->getIdMenuUsuario(),
                    'idMenu' => $menuUsuario->getIdMenu(),
                    'cvePermiso' => $menuUsuario->getCvePermiso(),
                    'C' => $permisosDto[0]->getInsertar(),
                    'R' => $permisosDto[0]->getConsultar(),
                    'U' => $permisosDto[0]->getActualizar(),
                    'D' => $permisosDto[0]->getEliminar(),
                    'P' => $menuUsuario->getPermitido()
                ];
            }
        }

        $data = [];
        $menusProcesados = [];

        // 3. MENÚS DEL PERFIL
        for ($i = 0; $i < count($rsptMenus['data']); $i++) {

            $menuPerfil = $rsptMenus['data'][$i];
            $idMenu = (int) $menuPerfil['idMenu'];

            $menusProcesados[$idMenu] = true;

            if (isset($menusUsuario[$idMenu])) {

                $data[] = [
                    'idMenu' => $idMenu,
                    'idMenuPerfil' => $menuPerfil['idMenuPerfil'],
                    'cvePermisoPerfil' => $menuPerfil['cvePermiso'],
                    'idMenuUsuario' => $menusUsuario[$idMenu]['idMenuUsuario'],
                    'cvePermisoUsuario' => $menusUsuario[$idMenu]['cvePermiso'],
                    'C' => $menusUsuario[$idMenu]['C'],
                    'R' => $menusUsuario[$idMenu]['R'],
                    'U' => $menusUsuario[$idMenu]['U'],
                    'D' => $menusUsuario[$idMenu]['D'],
                    'P' => $menusUsuario[$idMenu]['P'],
                    'origen' => 'USUARIO'
                ];
            } else {

                $data[] = [
                    'idMenu' => $idMenu,
                    'idMenuPerfil' => $menuPerfil['idMenuPerfil'],
                    'cvePermisoPerfil' => $menuPerfil['cvePermiso'],
                    'idMenuUsuario' => null,
                    'cvePermisoUsuario' => null,
                    'C' => $menuPerfil['C'],
                    'R' => $menuPerfil['R'],
                    'U' => $menuPerfil['U'],
                    'D' => $menuPerfil['D'],
                    'P' => ($menuPerfil['C'] === 'S' || $menuPerfil['R'] === 'S') ? 'S' : 'N',
                    'origen' => 'PERFIL'
                ];
            }
        }

        // 4. MENÚS EXCLUSIVOS DE USUARIO
        $menusUsuario = array_values($menusUsuario);

        for ($i = 0; $i < count($menusUsuario); $i++) {

            $menuUsuario = $menusUsuario[$i];
            $idMenu = (int) $menuUsuario['idMenu'];

            if (isset($menusProcesados[$idMenu])) {
                continue;
            }

            $data[] = [
                'idMenu' => $idMenu,
                'idMenuPerfil' => null,
                'cvePermisoPerfil' => null,
                'idMenuUsuario' => $menuUsuario['idMenuUsuario'],
                'cvePermisoUsuario' => $menuUsuario['cvePermiso'],
                'C' => $menuUsuario['C'],
                'R' => $menuUsuario['R'],
                'U' => $menuUsuario['U'],
                'D' => $menuUsuario['D'],
                'P' => $menuUsuario['P'],
                'origen' => 'USUARIO'
            ];
        }

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $data;
        $rspt['totalCount'] = count($data);

        return $rspt;
    }

    public function mostrarUsuarios($params, $connect = null)
    {
        SessionHelper::isLogged();

        $search['fields'] = 'u.idUsuario, u.usuario,
        CONCAT(p.nombre, " ", p.paterno, " ", p.materno) AS nombreCompleto,
        de.cveServidorp, a.nombreAdscripcion';

        $search['tables'] = 'usuarios u
        INNER JOIN personas p ON p.idPersona = u.idPersona AND p.activo = "S"
        INNER JOIN datos_empleados de ON de.idPersona = p.idPersona AND de.activo = "S"
        INNER JOIN adscripciones a ON a.idAdscripcion = de.idAdscripcion AND a.activo = "S"';

        $search['conditions'] = 'u.activo = "S"';
        $search['bindings'] = [];

        $esRoot = isset($_SESSION['user']['perfiles']) && in_array('ROOT', array_column($_SESSION['user']['perfiles'], 'nombrePerfil'));
        if (!$esRoot) {
            $search['conditions'] .= ' AND u.idUsuario <> 1';
        }

        if (isset($params['nombre']) && trim($params['nombre']) !== '') {
            $nombre = trim(preg_replace('/\s+/', ' ', $params['nombre']));
            $palabras = explode(' ', $nombre);

            for ($i = 0; $i < count($palabras); $i++) {
                $search['conditions'] .= " AND CONCAT_WS(' ', p.nombre, p.paterno, p.materno) LIKE :nombre$i";
                $search['bindings'][":nombre$i"] = ['value' => '%' . $palabras[$i] . '%', 'type' => \PDO::PARAM_STR];
            }
        }

        if (isset($params['cveServidorp']) && trim($params['cveServidorp']) !== '') {
            $search['conditions'] .= ' AND de.cveServidorp LIKE :cveServidorp';
            $search['bindings'][':cveServidorp'] = ['value' => '%' . trim($params['cveServidorp']) . '%', 'type' => \PDO::PARAM_STR];
        }

        if (isset($params['usuario']) && trim($params['usuario']) !== '') {
            $search['conditions'] .= ' AND u.usuario LIKE :usuario';
            $search['bindings'][':usuario'] = ['value' => '%' . trim($params['usuario']) . '%', 'type' => \PDO::PARAM_STR];
        }

        if (isset($params['idAdscripcion']) && !empty($params['idAdscripcion'])) {
            $search['conditions'] .= ' AND de.idAdscripcion = :idAdscripcion';
            $search['bindings'][':idAdscripcion'] = ['value' => (int) $params['idAdscripcion'], 'type' => \PDO::PARAM_INT];
        }

        $selectDao = new SelectDAO();
        return $selectDao->selectDAO($search, $connect);
    }
}
