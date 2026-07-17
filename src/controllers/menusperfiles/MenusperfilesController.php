<?php

namespace app\controllers\menusperfiles;

use app\models\dao\menusperfiles\MenusperfilesDAO;
use app\models\dto\menusperfiles\MenusperfilesDTO;

use app\models\dao\menus\MenusDAO;
use app\models\dto\menus\MenusDTO;

use app\models\dao\permisos\PermisosDAO;
use app\models\dto\permisos\PermisosDTO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

use app\models\dao\select\SelectDAO;
use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\config\database\DatabaseConnection;

class MenusperfilesController
{
    public function __construct()
    {
    }

    public function validateMenusperfiles($menusperfilesDto)
    {
        $msj = '';

        if ($menusperfilesDto->getIdMenuPerfil() !== null && trim((string) $menusperfilesDto->getIdMenuPerfil()) !== '') {
            if (!ValidationHelper::isInt($menusperfilesDto->getIdMenuPerfil()) || (int) $menusperfilesDto->getIdMenuPerfil() <= 0) {
                $msj .= 'El idMenuPerfil no es válido<br>';
            } else {
                $menusperfilesDto->setIdMenuPerfil((int) $menusperfilesDto->getIdMenuPerfil());
            }
        }

        if ($menusperfilesDto->getIdPerfil() !== null && trim((string) $menusperfilesDto->getIdPerfil()) !== '') {
            if (!ValidationHelper::isInt($menusperfilesDto->getIdPerfil()) || (int) $menusperfilesDto->getIdPerfil() <= 0) {
                $msj .= 'El idPerfil no es válido<br>';
            } else {
                $menusperfilesDto->setIdPerfil((int) $menusperfilesDto->getIdPerfil());
            }
        }

        if ($menusperfilesDto->getIdMenu() !== null && trim((string) $menusperfilesDto->getIdMenu()) !== '') {
            if (!ValidationHelper::isInt($menusperfilesDto->getIdMenu()) || (int) $menusperfilesDto->getIdMenu() <= 0) {
                $msj .= 'El idMenu no es válido<br>';
            } else {
                $menusperfilesDto->setIdMenu((int) $menusperfilesDto->getIdMenu());
            }
        }

        if ($menusperfilesDto->getCvePermiso() !== null && trim((string) $menusperfilesDto->getCvePermiso()) !== '') {
            if (!ValidationHelper::isInt($menusperfilesDto->getCvePermiso()) || (int) $menusperfilesDto->getCvePermiso() <= 0) {
                $msj .= 'El cvePermiso no es válido<br>';
            } else {
                $menusperfilesDto->setCvePermiso((int) $menusperfilesDto->getCvePermiso());
            }
        }

        if ($menusperfilesDto->getActivo() !== null && trim((string) $menusperfilesDto->getActivo()) !== '') {
            $menusperfilesDto->setActivo(strtoupper(trim((string) $menusperfilesDto->getActivo())));
            if ($menusperfilesDto->getActivo() !== 'S' && $menusperfilesDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $menusperfilesDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    private function obtenerMenusPadres($idMenu, $idPerfil)
    {
        $menusPadres = [];

        $params['fields'] = 'm.idMenu, m.idMenuPadre, m.titulo, mp.idMenuPerfil, mp.cvePermiso, 
            p.insertar AS C, p.consultar AS R, p.actualizar AS U, p.eliminar AS D ';
        $params['tables'] = 'menus m
            LEFT JOIN menus_perfiles mp ON mp.idMenu = m.idMenu AND mp.idPerfil = :idPerfil AND mp.activo = "S"
            LEFT JOIN permisos p ON p.cvePermiso = mp.cvePermiso AND p.activo = "S"';
        $params['conditions'] = 'm.activo = "S" AND m.idMenu = :idMenu';

        $selectDao = new SelectDAO();
        while ($idMenu !== null && (int) $idMenu > 0) {
            $params['bindings'] = [
                ':idPerfil' => ['value' => $idPerfil, 'type' => \PDO::PARAM_INT],
                ':idMenu' => ['value' => $idMenu, 'type' => \PDO::PARAM_INT]
            ];
            $menu = $selectDao->selectDAO($params);
            if ($menu['status'] !== 'success' || (int) $menu['totalCount'] <= 0) {
                break;
            }

            $menu = $menu['data'][0];

            $menusPadres[] = $menu;

            $idMenu = $menu['idMenuPadre'];
        }

        return array_reverse($menusPadres);
    }
    
    private function guardarPermisoMenuPerfilInterno($idPerfil, $idMenu, $permisos, $connect)
    {
        $menusperfilesDao = new MenusperfilesDAO();
        $permisosDao = new PermisosDAO();

        $menusperfilesDtoTmp = new MenusperfilesDTO();
        $menusperfilesDtoTmp->setIdPerfil($idPerfil);
        $menusperfilesDtoTmp->setIdMenu($idMenu);

        $registroActual = $this->selectMenusperfiles($menusperfilesDtoTmp, $connect);

        $permisosDto = new PermisosDTO();
        $permisosDto->setInsertar($permisos['C']);
        $permisosDto->setConsultar($permisos['R']);
        $permisosDto->setActualizar($permisos['U']);
        $permisosDto->setEliminar($permisos['D']);
        $permisosDto->setActivo('S');

        if ($registroActual['status'] === 'success' && (int) $registroActual['totalCount'] > 0) {
            $registroAnterior = $registroActual['data'];

            if ($registroAnterior[0]['C'] === $permisos['C'] && $registroAnterior[0]['R'] === $permisos['R'] && $registroAnterior[0]['U'] === $permisos['U'] && $registroAnterior[0]['D'] === $permisos['D']) {
                return ['afecto' => false, 'cveAccion' => null, 'anterior' => $registroAnterior, 'nuevo' => $registroAnterior];
            }

            $permisosDto->setCvePermiso($registroActual['data'][0]['cvePermiso']);

            $permisosDto = $permisosDao->updatePermisos($permisosDto, $connect);
            if ($permisosDto === '') {
                throw new \Exception('No se pudo actualizar los permisos del menú');
            }
        } else {
            $permisosDto = $permisosDao->insertPermisos($permisosDto, $connect);
            if ($permisosDto === '') {
                throw new \Exception('No se pudo registrar los permisos del menú');
            }

            $menusperfilesDto = new MenusperfilesDTO();
            $menusperfilesDto->setIdPerfil($idPerfil);
            $menusperfilesDto->setIdMenu($idMenu);
            $menusperfilesDto->setCvePermiso($permisosDto[0]->getCvePermiso());
            $menusperfilesDto->setActivo('S');

            $menusperfilesDto = $menusperfilesDao->insertMenusperfiles($menusperfilesDto, $connect);
            if ($menusperfilesDto === '') {
                throw new \Exception('No se pudo registrar el menú al perfil');
            }
        }

        $menusperfilesDtoNew = new MenusperfilesDTO();
        $menusperfilesDtoNew->setIdPerfil($idPerfil);
        $menusperfilesDtoNew->setIdMenu($idMenu);

        $registroNuevo = $this->selectMenusperfiles($menusperfilesDtoNew, $connect);
        if ($registroNuevo['status'] !== 'success' || (int) $registroNuevo['totalCount'] <= 0) {
            throw new \Exception('No se pudo obtener el registro actualizado del menú');
        }

        return ['afecto' => true, 'cveAccion' => isset($registroAnterior) ? 15 : 14, 'anterior' => $registroAnterior ?? null, 'nuevo' => $registroNuevo['data']];
    }

    private function permisosTieneActivo($permisos)
    {
        return $permisos['C'] === 'S' || $permisos['R'] === 'S' || $permisos['U'] === 'S' || $permisos['D'] === 'S';
    }

    private function permisosTodosN($permisos)
    {
        return $permisos['C'] === 'N' && $permisos['R'] === 'N' && $permisos['U'] === 'N' && $permisos['D'] === 'N';
    }

    private function permisosTodosS()
    {
        return ['C' => 'S', 'R' => 'S', 'U' => 'S', 'D' => 'S'];
    }

    private function obtenerMenusHijos($idMenu, $idPerfil)
    {
        $menusHijos = [];
        $pendientes = [$idMenu];
        $selectDao = new SelectDAO();

        $params['fields'] = 'm.idMenu, m.idMenuPadre, m.titulo, mp.idMenuPerfil, mp.cvePermiso,
                p.insertar AS C, p.consultar AS R, p.actualizar AS U, p.eliminar AS D';
        $params['tables'] = 'menus m
                LEFT JOIN menus_perfiles mp ON mp.idMenu = m.idMenu AND mp.idPerfil = :idPerfil AND mp.activo = "S"
                LEFT JOIN permisos p ON p.cvePermiso = mp.cvePermiso AND p.activo = "S"';
        $params['conditions'] = 'm.activo = "S" AND m.idMenuPadre = :idMenuPadre';
        while (count($pendientes) > 0) {
            $idMenuPadre = array_shift($pendientes);

            $params['bindings'] = [
                ':idPerfil' => ['value' => $idPerfil, 'type' => \PDO::PARAM_INT],
                ':idMenuPadre' => ['value' => $idMenuPadre, 'type' => \PDO::PARAM_INT]
            ];

            $rspt = $selectDao->selectDAO($params);
            if ($rspt['status'] === 'success' && (int) $rspt['totalCount'] > 0) {
                for ($i = 0; $i < count($rspt['data']); $i++) {
                    $menusHijos[] = $rspt['data'][$i];
                    $pendientes[] = $rspt['data'][$i]['idMenu'];
                }
            }
        }

        return $menusHijos;
    }

    public function guardarMenuperfil($menusperfilesDto, $permisos, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        $cveAccion = 14;
        $txtAccion = 'ALTA PERMISO PERFIL';
        $menusPadres = '';

        try {
            $menusperfilesDto = $this->validateMenusperfiles($menusperfilesDto);
            if (is_array($menusperfilesDto) && $menusperfilesDto['status'] === 'error') {
                throw new \Exception($menusperfilesDto['msj']);
            }

            $msj = '';

            if ((string) $menusperfilesDto->getIdPerfil() === '' || (int) $menusperfilesDto->getIdPerfil() <= 0) {
                $msj .= 'El idPerfil es requerido<br>';
            }

            if ((string) $menusperfilesDto->getIdMenu() === '' || (int) $menusperfilesDto->getIdMenu() <= 0) {
                $msj .= 'El idMenu es requerido<br>';
            }

            if (!is_array($permisos)) {
                $msj .= 'Los permisos son requeridos<br>';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }

            $menusperfilesDao = new MenusperfilesDAO();

            // 1. BUSCAMOS REGISTRO PREVIO
            $menusperfilesDtoTmp = new MenusperfilesDTO();
            $menusperfilesDtoTmp->setIdPerfil($menusperfilesDto->getIdPerfil());
            $menusperfilesDtoTmp->setIdMenu($menusperfilesDto->getIdMenu());
            $menusperfilesDtoTmp = $menusperfilesDao->selectMenusperfiles($menusperfilesDtoTmp);
            if ($menusperfilesDtoTmp !== '') {
                $cveAccion = 15;
                $txtAccion = 'MODIFICACIÓN PERMISO PERFIL';

                $menusperfilesDtoTmp = $menusperfilesDtoTmp[0];
                $menusperfilesDtoTmp = $this->selectMenusperfiles($menusperfilesDtoTmp);

                if ($menusperfilesDtoTmp['status'] !== 'success' || (int) $menusperfilesDtoTmp['totalCount'] <= 0) {
                    throw new \Exception('No se encontró el registro a actualizar');
                }

                $menusperfilesDtoTmp = $menusperfilesDtoTmp['data'];
            }

            // 2. VALIDAMOS MENÚ
            $menusDao = new MenusDAO();
            $menusDto = new MenusDTO();
            $menusDto->setIdMenu($menusperfilesDto->getIdMenu());
            $menusDto->setActivo('S');
            $menusDto = $menusDao->selectMenus($menusDto);
            if ($menusDto === '') {
                throw new \Exception('No se encontró el menú, verificar información');
            }

            // 2.1 OBTENEMOS PADRES SI EXISTEN
            if ($menusDto[0]->getIdMenuPadre() !== null) {
                $menusPadres = $this->obtenerMenusPadres($menusDto[0]->getIdMenuPadre(), $menusperfilesDto->getIdPerfil());
            }

            $bitacoraCtrl = new BitacoramovimientosController();

            // 3. TRANSACCIÓN
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            // 4. SI EL MENÚ TIENE PADRES Y SE ACTIVA ALGO, ASEGURAMOS PADRES
            if (is_array($menusPadres) && count($menusPadres) > 0 && $this->permisosTieneActivo($permisos)) {
                for ($i = 0; $i < count($menusPadres); $i++) {
                    $menuPadreBitacora = $this->guardarPermisoMenuPerfilInterno($menusperfilesDto->getIdPerfil(), $menusPadres[$i]['idMenu'], $this->permisosTodosS(), $connect);
                    if ($menuPadreBitacora['afecto']) {
                        $txtAccionPadre = ((int) $menuPadreBitacora['cveAccion'] === 14) ? 'ALTA PERMISO PERFIL PADRE POR ACTIVACIÓN DE HIJO' : 'MODIFICACIÓN PERMISO PERFIL PADRE POR ACTIVACIÓN DE HIJO';

                        $extraPadre = [];
                        if ((int) $menuPadreBitacora['cveAccion'] === 15) {
                            $extraPadre['table'] = 'permisos';
                            $extraPadre['id'] = $menuPadreBitacora['anterior'][0]['cvePermiso'];
                        }

                        $rsptBitacora = $bitacoraCtrl->agregarBitacora($menuPadreBitacora['cveAccion'], 'success', $txtAccionPadre, 'JSON', $menuPadreBitacora['nuevo'], $menuPadreBitacora['anterior'], $extraPadre, true, $connect);
                        if ($rsptBitacora === '') {
                            throw new \Exception('No se pudo guardar en bitácora del menú padre');
                        }
                    }
                }
            }

            // 5. GUARDAMOS O ACTUALIZAMOS EL MENÚ SELECCIONADO
            $menuPrincipalBitacora = $this->guardarPermisoMenuPerfilInterno($menusperfilesDto->getIdPerfil(), $menusperfilesDto->getIdMenu(), $permisos, $connect);

            // 6. SI EL MENÚ SE DEJÓ TODO EN N, DESACTIVAMOS HIJOS Y NIETOS EXISTENTES
            if ($this->permisosTodosN($permisos)) {
                $menusHijos = $this->obtenerMenusHijos($menusperfilesDto->getIdMenu(), $menusperfilesDto->getIdPerfil());

                if (is_array($menusHijos) && count($menusHijos) > 0) {
                    for ($i = 0; $i < count($menusHijos); $i++) {
                        if ($menusHijos[$i]['cvePermiso'] !== null) {
                            $menuHijoBitacora = $this->guardarPermisoMenuPerfilInterno($menusperfilesDto->getIdPerfil(), $menusHijos[$i]['idMenu'], ['C' => 'N', 'R' => 'N', 'U' => 'N', 'D' => 'N'], $connect);
                            if ($menuHijoBitacora['afecto']) {
                                $txtAccionHijo = 'MODIFICACIÓN PERMISO PERFIL HIJO POR DESACTIVACIÓN DE PADRE';

                                $extraHijo = [];
                                if ((int) $menuHijoBitacora['cveAccion'] === 15) {
                                    $extraHijo['table'] = 'permisos';
                                    $extraHijo['id'] = $menuHijoBitacora['anterior'][0]['cvePermiso'];
                                }

                                $rsptBitacora = $bitacoraCtrl->agregarBitacora($menuHijoBitacora['cveAccion'], 'success', $txtAccionHijo, 'JSON', $menuHijoBitacora['nuevo'], $menuHijoBitacora['anterior'], $extraHijo, true, $connect);

                                if ($rsptBitacora === '') {
                                    throw new \Exception('No se pudo guardar en bitácora del menú hijo');
                                }
                            }
                        }
                    }
                }
            }

            // 7. BITÁCORA
            if ($menuPrincipalBitacora['afecto']) {
                if ((int) $cveAccion === 14) {
                    $rsptBitacora = $bitacoraCtrl->agregarBitacora($cveAccion, 'success', $txtAccion, 'JSON', $menuPrincipalBitacora['nuevo'], null, null, true, $connect);
                } else {
                    $extra = [];
                    $extra['table'] = 'permisos';
                    $extra['id'] = $menusperfilesDtoTmp[0]['cvePermiso'];
                    $rsptBitacora = $bitacoraCtrl->agregarBitacora($cveAccion, 'success', $txtAccion, 'JSON', $menuPrincipalBitacora['nuevo'], $menusperfilesDtoTmp, $extra, true, $connect);
                }

                if ($rsptBitacora === '') {
                    throw new \Exception('No se pudo guardar en bitácora');
                }
            }

            $connect->commit();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Permiso guardado correctamente';
            $rspt['data']['idMenuPerfil'] = $menuPrincipalBitacora['nuevo'][0]['idMenuPerfil'];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectMenusperfiles($menusperfilesDto, $connect = null, $opts = [])
    {
        $menusperfilesDto = $this->validateMenusperfiles($menusperfilesDto);
        if (is_array($menusperfilesDto) && $menusperfilesDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $menusperfilesDto['msj'], 'data' => null];
        }

        $params['fields'] = 'mp.idMenuPerfil, mp.idMenu, mp.cvePermiso,
                    m.idMenuPadre, m.titulo, m.vista, m.ruta, m.icono, m.esContenedor,
                    p.insertar AS C, p.consultar AS R, p.actualizar AS U, p.eliminar AS D';
        $params['tables'] = 'menus_perfiles mp
                    INNER JOIN menus m ON m.idMenu = mp.idMenu AND m.activo = "S"
                    INNER JOIN permisos p ON p.cvePermiso = mp.cvePermiso AND p.activo = "S"';
        $params['conditions'] = 'mp.activo = "S" AND mp.idPerfil = :idPerfil';
        $params['bindings'] = [':idPerfil' => ['value' => $menusperfilesDto->getIdPerfil(), 'type' => \PDO::PARAM_INT]];

        if ($menusperfilesDto->getIdMenu() !== null && $menusperfilesDto->getIdMenu() !== '' && (int) $menusperfilesDto->getIdMenu() > 0) {
            $params['conditions'] .= ' AND mp.idMenu = :idMenu';
            $params['bindings'][':idMenu'] = ['value' => $menusperfilesDto->getIdMenu(), 'type' => \PDO::PARAM_INT];
        }
        
        $selectDao = new SelectDAO();
        return $selectDao->selectDAO($params, $connect);
    }
}
