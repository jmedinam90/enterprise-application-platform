<?php

namespace app\controllers\inicio;

use app\helpers\SessionHelper;
use app\helpers\UtilityHelper;

use app\models\dao\sistemas\SistemasDAO;
use app\models\dto\sistemas\SistemasDTO;

use app\models\dao\usuarios\UsuariosDAO;
use app\models\dto\usuarios\UsuariosDTO;

use app\models\dao\select\SelectDAO;

class InicioController
{
    public function dataProfile()
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            SessionHelper::isLogged();

            $user = $_SESSION['user'] ?? [];
            $system = $_SESSION['system'] ?? [];
            $perfiles = $user['perfiles'] ?? [];
            $viewMap = $_SESSION['view_map'] ?? [];
            $perfilActivo = $user['perfilActivo'] ?? [];

            $nombreUsuario = trim(($user['nombre'] ?? '') . ' ' . ($user['paterno'] ?? '') . ' ' . ($user['materno'] ?? ''));
            if ($nombreUsuario === '') {
                $nombreUsuario = $user['usuario'] ?? 'Usuario';
            }

            $perfil = $perfilActivo['nombrePerfil'] ?? 'Sin perfil activo';

            $nombreSistema = 'No cuenta con sistema asignado';
            if (count($system) > 0) {
                $sistemasDao = new SistemasDAO();
                $sistemasDto = new SistemasDTO();
                $sistemasDto->setClaveSistema($system['claveSistema']);
                $sistemasDto->setActivo('S');
                $sistemasDto = $sistemasDao->selectSistemas($sistemasDto);
                if ($sistemasDto !== '') {
                    // $nombreSistema = $sistemasDto[0]->getNombreSistema();
                    $nombreSistema = 'Sistema de Administración de Usuarios';
                }
            }
            
            $ultimoLogin = 'Sin registro';
            if (count($user) > 0) {
                $usuariosDao = new UsuariosDAO();
                $usuarioDto = new UsuariosDTO;
                $usuarioDto->setIdUsuario($user['idUsuario']);
                $usuarioDto = $usuariosDao->selectUsuarios($usuarioDto);
                if ($usuarioDto !== '') {
                    $ultimoLogin = $usuarioDto[0]->getUltimoLogin() !== null ? UtilityHelper::formatDateTime($usuarioDto[0]->getUltimoLogin()) : 'Sin Registro';
                }
            }
            
            $totalPerfiles = count($perfiles);
            $totalVistas = count($viewMap);
            $adscripcion = $user['empleado']['nombreAdscripcion'] ?? 'Sin adscripción';

            $totalesDashboard = $this->getTotalesDashboard();
            $dashboardPorSistema = $this->getDashboardPorSistema();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Consulta exitosa';
            $rspt['data'] = [
                'nombreUsuario' => $nombreUsuario,
                'perfil' => $perfil,
                'sistema' => $nombreSistema,
                'totalPerfiles' => $totalPerfiles,
                'totalVistas' => $totalVistas,
                'ultimoLogin' => $ultimoLogin,
                'adscripcion' => $adscripcion,
                'dashboardSistema' => [
                    'totales' => $totalesDashboard,
                    'sistemas' => $dashboardPorSistema
                ]
            ];
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    private function getTotalesDashboard()
    {
        $selectDao = new SelectDAO();

        $totales = [
            'totalSistemas' => 0,
            'totalPerfiles' => 0,
            'totalUsuariosHabilitados' => 0,
            'totalUsuarios' => 0
        ];

        // Sistemas activos
        $params = [];
        $params['fields'] = 'COUNT(*) AS total';
        $params['tables'] = 'sistemas';
        $params['conditions'] = 'activo = "S"';

        $rspt = $selectDao->selectDAO($params);
        if ($rspt['status'] === 'success' && !empty($rspt['data'])) {
            $totales['totalSistemas'] = (int) $rspt['data'][0]['total'];
        }

        // Perfiles activos
        $params = [];
        $params['fields'] = 'COUNT(*) AS total';
        $params['tables'] = 'perfiles';
        $params['conditions'] = 'activo = "S"';

        $rspt = $selectDao->selectDAO($params);
        if ($rspt['status'] === 'success' && !empty($rspt['data'])) {
            $totales['totalPerfiles'] = (int) $rspt['data'][0]['total'];
        }

        // Usuarios habilitados
        $params = [];
        $params['fields'] = 'COUNT(*) AS total';
        $params['tables'] = 'usuarios';
        $params['conditions'] = 'activo = "S" AND habilitado = "S"';

        $rspt = $selectDao->selectDAO($params);
        if ($rspt['status'] === 'success' && !empty($rspt['data'])) {
            $totales['totalUsuariosHabilitados'] = (int) $rspt['data'][0]['total'];
        }

        // Usuarios registrados activos
        $params = [];
        $params['fields'] = 'COUNT(*) AS total';
        $params['tables'] = 'usuarios';
        $params['conditions'] = 'activo = "S"';

        $rspt = $selectDao->selectDAO($params);
        if ($rspt['status'] === 'success' && !empty($rspt['data'])) {
            $totales['totalUsuarios'] = (int) $rspt['data'][0]['total'];
        }

        return $totales;
    }

    private function getDashboardPorSistema()
    {
        $selectDao = new SelectDAO();

        $params = [];
        $params['fields'] = 's.idSistema, s.nombreSistema,
                        COUNT(DISTINCT p.idPerfil) AS totalPerfiles,
                        COUNT(DISTINCT CASE WHEN u.activo = "S" AND u.habilitado = "S" THEN u.idUsuario END) AS usuariosHabilitados,
                        COUNT(DISTINCT CASE WHEN u.activo = "S" THEN u.idUsuario END) AS usuariosRegistrados';
        $params['tables'] = 'sistemas s
                            LEFT JOIN perfiles p ON p.idSistema = s.idSistema AND p.activo = "S"
                            LEFT JOIN usuarios_perfiles up ON up.idPerfil = p.idPerfil AND up.activo = "S"
                            LEFT JOIN usuarios u ON u.idUsuario = up.idUsuario';

        $params['conditions'] = 's.activo = "S"';
        $params['groups'] = 'idSistema, nombreSistema';
        $params['orders'] = 'nombreSistema ASC';

        $rspt = $selectDao->selectDAO($params);

        if ($rspt['status'] !== 'success' || empty($rspt['data'])) {
            return [];
        }

        $data = [];

        for ($i = 0; $i < count($rspt['data']); $i++) {
            $data[] = [
                'idSistema' => (int) $rspt['data'][$i]['idSistema'],
                'nombreSistema' => $rspt['data'][$i]['nombreSistema'],
                'totalPerfiles' => (int) $rspt['data'][$i]['totalPerfiles'],
                'usuariosHabilitados' => (int) $rspt['data'][$i]['usuariosHabilitados'],
                'usuariosRegistrados' => (int) $rspt['data'][$i]['usuariosRegistrados']
            ];
        }

        return $data;
    }
}
