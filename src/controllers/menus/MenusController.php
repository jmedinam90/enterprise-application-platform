<?php

namespace app\controllers\menus;

use app\models\dao\menus\MenusDAO;
use app\models\dto\menus\MenusDTO;

use app\models\dto\menusperfiles\MenusperfilesDTO;
use app\controllers\menusperfiles\MenusperfilesController;

use app\controllers\menususuarios\MenususuariosController;
use app\models\dto\menususuarios\MenususuariosDTO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;
use app\helpers\SessionHelper;

use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\config\database\DatabaseConnection;

class MenusController
{
    public function __construct()
    {
    }

    public function validateMenus($menusDto)
    {
        $msj = '';

        if ($menusDto->getIdMenu() !== null && trim((string) $menusDto->getIdMenu()) !== '') {
            if (!ValidationHelper::isInt($menusDto->getIdMenu()) || (int) $menusDto->getIdMenu() <= 0) {
                $msj .= 'El idMenu no es válido<br>';
            } else {
                $menusDto->setIdMenu((int) $menusDto->getIdMenu());
            }
        }

        if ($menusDto->getIdSistema() !== null && trim((string) $menusDto->getIdSistema()) !== '') {
            if (!ValidationHelper::isInt($menusDto->getIdSistema()) || (int) $menusDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema no es válido<br>';
            } else {
                $menusDto->setIdSistema((int) $menusDto->getIdSistema());
            }
        }

        if ($menusDto->getIdMenuPadre() !== null && trim((string) $menusDto->getIdMenuPadre()) !== '') {
            if (!ValidationHelper::isInt($menusDto->getIdMenuPadre()) || (int) $menusDto->getIdMenuPadre() <= 0) {
                $msj .= 'El idMenuPadre no es válido<br>';
            } else {
                $menusDto->setIdMenuPadre((int) $menusDto->getIdMenuPadre());
            }
        }

        $titulo = trim((string) $menusDto->getTitulo());
        if ($titulo !== '') {
            if (!ValidationHelper::isText($titulo)) {
                $msj .= 'El titulo no es válido<br>';
            } else {
                $menusDto->setTitulo($titulo);
            }
        }

        $vista = trim((string) $menusDto->getVista());
        if ($vista !== '') {
            if (!ValidationHelper::isText($vista)) {
                $msj .= 'El vista no es válido<br>';
            } else {
                $menusDto->setVista($vista);
            }
        }

        $ruta = trim((string) $menusDto->getRuta());
        if ($ruta !== '') {
            if (!ValidationHelper::isText($ruta)) {
                $msj .= 'El ruta no es válido<br>';
            } else {
                $menusDto->setRuta($ruta);
            }
        }

        $icono = trim((string) $menusDto->getIcono());
        if ($icono !== '') {
            if (!ValidationHelper::isText($icono)) {
                $msj .= 'El icono no es válido<br>';
            } else {
                $menusDto->setIcono($icono);
            }
        }

        if ($menusDto->getOrden() !== null && trim((string) $menusDto->getOrden()) !== '') {
            if (!ValidationHelper::isInt($menusDto->getOrden()) || (int) $menusDto->getOrden() < 0) {
                $msj .= 'El orden no es válido<br>';
            } else {
                $menusDto->setOrden((int) $menusDto->getOrden());
            }
        }

        $esContenedor = trim((string) $menusDto->getEsContenedor());
        if ($esContenedor !== '') {
            if (!ValidationHelper::isText($esContenedor)) {
                $msj .= 'El esContenedor no es válido<br>';
            } else {
                $menusDto->setEsContenedor($esContenedor);
            }
        }

        if ($menusDto->getActivo() !== null && trim((string) $menusDto->getActivo()) !== '') {
            $menusDto->setActivo(strtoupper(trim((string) $menusDto->getActivo())));
            if ($menusDto->getActivo() !== 'S' && $menusDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $menusDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertMenu($menusDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            $menusDto = $this->validateMenus($menusDto);
            if (is_array($menusDto) && $menusDto['status'] === 'error') {
                throw new \Exception($menusDto['msj']);
            }
    
            $msj = '';
    
            if ((string) $menusDto->getIdSistema() === '' || (int) $menusDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema es requerido<br>';
            }
    
            if (trim((string) $menusDto->getTitulo()) === '') {
                $msj .= 'El titulo es requerido<br>';
            }
    
            if ((string) $menusDto->getOrden() === '' || (int) $menusDto->getOrden() < 0) {
                $msj .= 'El orden es requerido<br>';
            }
    
            if (trim((string) $menusDto->getEsContenedor()) === '') {
                $msj .= 'El esContenedor es requerido<br>';
            }
    
            if ($msj !== '') {
                throw new \Exception($msj);
            }

            # COMIENZA LA TRANSACCION
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            $menusDao = new MenusDAO();
            $menusDto = $menusDao->insertMenus($menusDto, $connect);
            if ($menusDto === '') {
                throw new \Exception('No se pudo insertar');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(11, 'success', 'ALTA DE MENÚ', 'JSON', $menusDto, null, null, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();
            
            $rspt = ['status' => 'success', 'msj' => 'Menú registrado correctamente', 'data' => $this->dataToArray($menusDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectMenus($menusDto, $connect = null, $opts = [])
    {
        $menusDto = $this->validateMenus($menusDto);
        if (is_array($menusDto) && $menusDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $menusDto['msj'], 'data' => null];
        }

        $menusDao = new MenusDAO();
        if ($opts !== []) {
            $totalCount = $menusDao->selectMenus($menusDto, $connect, null, 'COUNT(*) as total');
            if ((int) $totalCount['total'] <= 0) {
                return ['status' => 'error', 'msj' => '1 - No se encontraron registros', 'data' => null];
            }
        }
        $menusDto = $menusDao->selectMenus($menusDto, $connect, $opts);
        if ($menusDto === '') {
            return ['status' => 'error', 'msj' => '2 - No se encontraron registros', 'data' => null];
        }

        $paginacion = [];
        if (isset($opts['pagination']) && is_array($opts['pagination'])) {
            $limit = (int) ($opts['pagination']['limit'] ?? 0);
            $offset = (int) ($opts['pagination']['offset'] ?? 0);

            $paginacion['limit'] = $limit;
            $paginacion['offset'] = $offset;
            $paginacion['totalPages'] = ($limit > 0) ? (int) ceil((int) $totalCount['total'] / $limit) : 1;
            $paginacion['currentPage'] = ($limit > 0) ? (int) floor($offset / $limit) + 1 : 1;
        }
        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $this->dataToArray($menusDto);

        if ($opts === []) {
            $rspt['totalCount'] = \count($menusDto);
        } else {
            $rspt['totalCount'] = $totalCount['total'];
            $rspt['pagination'] = $paginacion;
        }
        return $rspt;
    }

    public function updateMenu($menusDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            $menusDto = $this->validateMenus($menusDto);
            if (is_array($menusDto) && $menusDto['status'] === 'error') {
                throw new \Exception($menusDto['msj']);
            }
    
            $msj = '';
    
            if ($menusDto->getIdMenu() === null || (string) $menusDto->getIdMenu() === '') {
                $msj .= 'El idMenu es requerido<br>';
            }
    
            if ((string) $menusDto->getIdSistema() === '' || (int) $menusDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema es requerido<br>';
            }
    
            if (trim((string) $menusDto->getTitulo()) === '') {
                $msj .= 'El titulo es requerido<br>';
            }
    
            if ((string) $menusDto->getOrden() === '' || (int) $menusDto->getOrden() < 0) {
                $msj .= 'El orden es requerido<br>';
            }
    
            if (trim((string) $menusDto->getEsContenedor()) === '') {
                $msj .= 'El esContenedor es requerido<br>';
            }
    
            if ($msj !== '') {
                throw new \Exception($msj);
            }
            
            $menusDao = new MenusDAO();
            $menusDtoTmp = new MenusDTO();
            $menusDtoTmp->setIdMenu($menusDto->getIdMenu());
            $menusDtoTmp = $menusDao->selectMenus($menusDtoTmp);
            if ($menusDtoTmp === '') {
                throw new \Exception('No se encontraron los datos previos para la actualización');
            }
            
            # COMIENZA LA TRANSACCION
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();
            
            $menusDto = $menusDao->updateMenus($menusDto, $connect);
            if ($menusDto === '') {
                throw new \Exception('No se actualizo correctamente el Menú');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $extra['table'] = 'menus';
            $extra['id'] = $menusDto[0]->getIdMenu();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(12, 'success', 'MODIFICACIÓN DEL MENU', 'JSON', $menusDto, $menusDtoTmp, $extra, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();
    
            $rspt = ['status' => 'success', 'msj' => 'Menú actualizado correctamente', 'data' => $this->dataToArray($menusDto)];
        } catch (\Exception $e) {
            if ($connect != null && $connect->inTrnsaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function deleteMenu($menusDto, $connect = null) {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            $menusDao = new MenusDAO();
            $menusDtoTmp = new MenusDTO();
            $menusDtoTmp->setIdMenuPadre($menusDto->getIdMenu());
            $menusDtoTmp->setActivo('S');
            $menusDtoTmp = $menusDao->selectMenus($menusDtoTmp);
            if ($menusDtoTmp !== '') {
                throw new \Exception('No se puede eliminar el menu, porque tiene menus/opciones hijos activos');
            }

            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            $menusDto = $menusDao->updateMenus($menusDto, $connect);
            if ($menusDto === '') {
                throw new \Exception('No se pudo eliminar el menú');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(13, 'success', 'ELIMINACIÓN DE MENÚ', 'JSON', $menusDto, null, null, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Menú eliminado correctamente';
        } catch (\Exception $e) {
            if ($connect != null && $connect->inTrnsaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    private function construirRutasMenus($menus)
    {
        $index = [];
        $resultado = [];

        foreach ($menus as $menu) {
            $index[$menu['idMenu']] = $menu;
        }

        foreach ($menus as $menu) {
            $ruta = [];
            $actual = $menu;

            while ($actual !== null) {
                array_unshift($ruta, $actual['titulo']);

                if (empty($actual['idMenuPadre'])) {
                    break;
                }

                $actual = $index[$actual['idMenuPadre']] ?? null;
            }

            $menu['rutaVisual'] = implode(' / ', $ruta);
            $menu['nivel'] = count($ruta) - 1;

            $resultado[] = $menu;
        }

        usort($resultado, function ($a, $b) {
            return strcmp($a['rutaVisual'], $b['rutaVisual']);
        });

        return $resultado;
    }

    public function consultarMenusSistema($menusDto)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        try {
            $rsptMenus = $this->selectMenus($menusDto);
            if ($rsptMenus['status'] === 'error' || (int) $rsptMenus['totalCount'] <= 0) {
                throw new \Exception('No se encontraron menus para el sistema');
            }

            $data = $this->construirRutasMenus($rsptMenus['data']);
            
            $rspt['status'] = 'success';
            $rspt['msj'] = 'Consulta Exitosa';
            $rspt['data'] = $data;
            $rspt['totalCount'] = $rsptMenus['totalCount'];
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    private function eliminarRamaMenu(&$mapFinal, $idMenu)
    {
        unset($mapFinal[(int) $idMenu]);

        $keys = array_keys($mapFinal);

        for ($i = 0; $i < count($keys); $i++) {
            $idActual = $keys[$i];

            if ((int) ($mapFinal[$idActual]['idMenuPadre'] ?? 0) === (int) $idMenu) {
                $this->eliminarRamaMenu($mapFinal, $idActual);
            }
        }
    }

    private function eliminarContenedoresVacios(&$mapFinal)
    {
        $huboCambios = true;

        while ($huboCambios) {
            $huboCambios = false;
            $keys = array_keys($mapFinal);

            for ($i = 0; $i < count($keys); $i++) {
                $idMenu = $keys[$i];

                if (!isset($mapFinal[$idMenu])) {
                    continue;
                }

                $menu = $mapFinal[$idMenu];

                if ($menu['esContenedor'] !== 'S') {
                    continue;
                }

                $tieneHijos = false;
                $keysHijos = array_keys($mapFinal);

                for ($j = 0; $j < count($keysHijos); $j++) {
                    $idHijo = $keysHijos[$j];

                    if ((int) ($mapFinal[$idHijo]['idMenuPadre'] ?? 0) === (int) $idMenu) {
                        $tieneHijos = true;
                        break;
                    }
                }

                if (!$tieneHijos) {
                    unset($mapFinal[$idMenu]);
                    $huboCambios = true;
                }
            }
        }
    }

    private function construirArbolMenu($mapFinal)
    {
        $nodes = [];
        $tree = [];

        $inicio = [
            'titulo' => 'Inicio',
            'clave' => 'Inicio',
            'icono' => 'fa-solid fa-home',
            'esPadre' => 'N',
            'children' => []
        ];

        $keys = array_keys($mapFinal);

        for ($i = 0; $i < count($keys); $i++) {
            $idMenu = $keys[$i];
            $menu = $mapFinal[$idMenu];

            $node = [
                'titulo' => $menu['titulo'],
                'icono' => $menu['icono'],
                'esPadre' => $menu['esContenedor'],
                'children' => []
            ];

            if ($menu['esContenedor'] === 'N') {
                $node['clave'] = $menu['vista'];
            }

            $nodes[$idMenu] = $node;
        }

        for ($i = 0; $i < count($keys); $i++) {
            $idMenu = $keys[$i];
            $menu = $mapFinal[$idMenu];
            $idPadre = $menu['idMenuPadre'];

            if ($idPadre === null || !isset($nodes[(int) $idPadre])) {
                $tree[] = &$nodes[$idMenu];
            } else {
                $nodes[(int) $idPadre]['children'][] = &$nodes[$idMenu];
            }
        }

        $this->ordenarArbolMenu($tree);

        array_unshift($tree, $inicio);

        return $tree;
    }

    private function ordenarArbolMenu(&$items)
    {
        usort($items, function ($a, $b) {
            return strcmp($a['titulo'], $b['titulo']);
        });

        for ($i = 0; $i < count($items); $i++) {
            if (isset($items[$i]['children']) && count($items[$i]['children']) > 0) {
                $this->ordenarArbolMenu($items[$i]['children']);
            }
        }
    }

    public function loadMenuSistema($dataSistema = [])
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            // 1. Determinar origen de la petición
            $esSistemaExterno = count($dataSistema) > 0;

            // 2. Obtener usuario, perfil y sistema
            if ($esSistemaExterno) {
                $idUsuario = (int) ($dataSistema['idUsuario'] ?? 0);
                $idPerfil = (int) ($dataSistema['idPerfil'] ?? 0);
                $claveSistema = trim($dataSistema['claveSistema'] ?? '');
                $idSistema = (int) ($dataSistema['idSistema'] ?? 0);
            } else {
                SessionHelper::isLogged();

                $idUsuario = (int) ($_SESSION['user']['idUsuario'] ?? 0);
                $idPerfil = (int) ($_SESSION['user']['perfilActivo']['idPerfil'] ?? 0);
                $claveSistema = $_SESSION['system']['claveSistema'] ?? 'EAP';
                $idSistema = (int) ($_SESSION['user']['perfilActivo']['idSistema'] ?? 0);
            }

            // 3. Validaciones generales
            if ($idUsuario <= 0) {
                throw new \Exception('Usuario no válido');
            }

            if ($idPerfil <= 0) {
                throw new \Exception('Perfil no válido');
            }

            if ($claveSistema === '') {
                throw new \Exception('Sistema no válido');
            }

            if ($idSistema <= 0) {
                throw new \Exception('IdSistema no válido');
            }

            // 4. Consultar menú base del perfil
            $menusperfilesController = new MenusperfilesController();
            $menusperfilesDto = new MenusperfilesDTO();
            $menusperfilesDto->setIdPerfil($idPerfil);
            $rsptMenusPerfil = $menusperfilesController->selectMenusperfiles($menusperfilesDto);
            if ($rsptMenusPerfil['status'] != 'success' || (int) $rsptMenusPerfil['totalCount'] <= 0) {
                throw new \Exception('No existen menús configurados para el perfil seleccionado');
            }

            $menusPerfil = $rsptMenusPerfil['data'];

            // 5. Consultar excepciones del usuario
            $menusUsuario = [];
            $menususuariosController = new MenususuariosController();
            $menususuariosDto = new MenususuariosDTO();
            $menususuariosDto->setIdUsuario($idUsuario);
            $menususuariosDto->setIdPerfil($idPerfil);
            $rsptMenusUsuario = $menususuariosController->selectMenususuariosDetalle($menususuariosDto);
            if (count($rsptMenusUsuario) > 0) {
                $menusUsuario = $rsptMenusUsuario;
            }

            // 6. Construir mapas de trabajo por idMenu
            $mapPerfil = [];
            $mapUsuario = [];

            for ($i = 0; $i < count($menusPerfil); $i++) {
                $mapPerfil[(int) $menusPerfil[$i]['idMenu']] = $menusPerfil[$i];
            }

            for ($i = 0; $i < count($menusUsuario); $i++) {
                $mapUsuario[(int) $menusUsuario[$i]['idMenu']] = $menusUsuario[$i];
            }

            // 7. Construir menú base desde perfil
            $mapFinal = $mapPerfil;

            // 8. Aplicar excepciones de usuario
            $keysUsuario = array_keys($mapUsuario);

            for ($i = 0; $i < count($keysUsuario); $i++) {
                $idMenu = $keysUsuario[$i];
                $menuUsuario = $mapUsuario[$idMenu];

                if ($menuUsuario['permitido'] === 'N') {
                    unset($mapFinal[$idMenu]);
                    continue;
                }

                $mapFinal[$idMenu] = $menuUsuario;
            }

            // 9. Consultar todos los menús activos del sistema
            $menusDto = new MenusDTO();
            $menusDto->setIdSistema($idSistema);
            $menusDto->setActivo('S');
            $rsptMenusSistema = $this->consultarMenusSistema($menusDto);
            if ($rsptMenusSistema['status'] != 'success' || (int) $rsptMenusSistema['totalCount'] <= 0) {
                throw new \Exception('No existen menús configurados para el sistema');
            }

            $menusSistema = $rsptMenusSistema['data'];

            $mapSistema = [];
            for ($i = 0; $i < count($menusSistema); $i++) {
                $mapSistema[(int) $menusSistema[$i]['idMenu']] = $menusSistema[$i];
            }

            // 10. Agregar padres faltantes para excepciones permitidas
            $keysUsuario = array_keys($mapUsuario);
            for ($i = 0; $i < count($keysUsuario); $i++) {
                $idMenu = $keysUsuario[$i];
                $menuUsuario = $mapUsuario[$idMenu];

                if ($menuUsuario['permitido'] !== 'S') {
                    continue;
                }

                $idPadre = $menuUsuario['idMenuPadre'];

                while ($idPadre !== null && (int) $idPadre > 0) {
                    $idPadre = (int) $idPadre;

                    if (!isset($mapFinal[$idPadre]) && isset($mapSistema[$idPadre])) {
                        $mapFinal[$idPadre] = $mapSistema[$idPadre];
                    }

                    $idPadre = $mapSistema[$idPadre]['idMenuPadre'] ?? null;
                }
            }

            // 11. Eliminar ramas completas por permitido = N
            $keysUsuario = array_keys($mapUsuario);

            for ($i = 0; $i < count($keysUsuario); $i++) {
                $idMenu = $keysUsuario[$i];
                $menuUsuario = $mapUsuario[$idMenu];

                if ($menuUsuario['permitido'] !== 'N') {
                    continue;
                }

                $this->eliminarRamaMenu($mapFinal, $idMenu);
            }

            // 12. Eliminar opciones sin permiso C ni R
            $keysFinal = array_keys($mapFinal);

            for ($i = 0; $i < count($keysFinal); $i++) {
                $idMenu = $keysFinal[$i];
                $menu = $mapFinal[$idMenu];

                if ($menu['esContenedor'] === 'N' && (($menu['C'] ?? 'N') !== 'S') && (($menu['R'] ?? 'N') !== 'S')) {
                    unset($mapFinal[$idMenu]);
                }
            }

            // 13. Eliminar contenedores vacíos
            $this->eliminarContenedoresVacios($mapFinal);

            // 14. Construir view_map
            $viewMap = [];

            // 15. Agregar vista Inicio
            if ($claveSistema === 'EAP') { 
                $viewMap['Inicio'] = [
                    'url' => __DIR__ . '/../../views/pages/inicio/InicioView.php',
                    'permisos' => [
                        'C' => 'S',
                        'R' => 'S',
                        'U' => 'N',
                        'D' => 'N'
                    ]
                ];
            } else {
                $viewMap['Inicio'] = [
                    'url' => '/../../views/pages/inicio/InicioView.php',
                    'permisos' => [
                        'C' => 'S',
                        'R' => 'S',
                        'U' => 'N',
                        'D' => 'N'
                    ]
                ];
            }
            $keysFinal = array_keys($mapFinal);

            for ($i = 0; $i < count($keysFinal); $i++) {
                $idMenu = $keysFinal[$i];
                $menuItem = $mapFinal[$idMenu];

                if ($menuItem['esContenedor'] === 'S') {
                    continue;
                }

                if (trim((string) ($menuItem['vista'] ?? '')) === '') {
                    continue;
                }

                if (trim((string) ($menuItem['ruta'] ?? '')) === '') {
                    continue;
                }
                if ($claveSistema === 'EAP') {
                    $viewMap[$menuItem['vista']] = [
                        'url' => __DIR__ . '/../../views/pages/' . $menuItem['ruta'],
                        'permisos' => [
                            'C' => $menuItem['C'] ?? 'N',
                            'R' => $menuItem['R'] ?? 'N',
                            'U' => $menuItem['U'] ?? 'N',
                            'D' => $menuItem['D'] ?? 'N'
                        ]
                    ];
                } else {
                    $viewMap[$menuItem['vista']] = [
                        'url' => '/../../views/pages/' . $menuItem['ruta'],
                        'permisos' => [
                            'C' => $menuItem['C'] ?? 'N',
                            'R' => $menuItem['R'] ?? 'N',
                            'U' => $menuItem['U'] ?? 'N',
                            'D' => $menuItem['D'] ?? 'N'
                        ]
                    ];
                }
            }

            // 16. Construir árbol del menú
            $menu = $this->construirArbolMenu($mapFinal);

            // 17. Respuesta 
            if ($claveSistema === 'EAP') {
                $_SESSION['view_map'] = $viewMap;

                $rspt['status'] = 'success';
                $rspt['msj'] = 'Menú cargado correctamente';
                $rspt['data'] = $menu;
                $rspt['totalCount'] = count($menu);
            } else {
                // 18. Respuesta sistema externo
                $rspt['status'] = 'success';
                $rspt['msj'] = 'Menú cargado correctamente';
                $rspt['data'] = [
                    'menu' => $menu,
                    'view_map' => $viewMap
                ];
                $rspt['totalCount'] = count($menu);
            }
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
