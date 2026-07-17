<?php

namespace app\controllers\perfiles;

use app\models\dao\perfiles\PerfilesDAO;
use app\models\dto\perfiles\PerfilesDTO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

use app\config\database\DatabaseConnection;
use app\controllers\bitacoramovimientos\BitacoramovimientosController;

class PerfilesController
{
    public function __construct() { }

    public function validatePerfiles($perfilesDto)
    {
        $msj = '';

        if ($perfilesDto->getIdPerfil() !== null && trim((string) $perfilesDto->getIdPerfil()) !== '') {
            if (!ValidationHelper::isInt($perfilesDto->getIdPerfil()) || (int) $perfilesDto->getIdPerfil() <= 0) {
                $msj .= 'El idPerfil no es válido<br>';
            } else {
                $perfilesDto->setIdPerfil((int) $perfilesDto->getIdPerfil());
            }
        }

        if ($perfilesDto->getIdSistema() !== null && trim((string) $perfilesDto->getIdSistema()) !== '') {
            if (!ValidationHelper::isInt($perfilesDto->getIdSistema()) || (int) $perfilesDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema no es válido<br>';
            } else {
                $perfilesDto->setIdSistema((int) $perfilesDto->getIdSistema());
            }
        }

        $nombrePerfil = trim((string) $perfilesDto->getNombrePerfil());
        if ($nombrePerfil !== '') {
            if (!ValidationHelper::isText($nombrePerfil)) {
                $msj .= 'El nombrePerfil no es válido<br>';
            } else {
                $perfilesDto->setNombrePerfil($nombrePerfil);
            }
        }

        $descripcion = trim((string) $perfilesDto->getDescripcion());
        if ($descripcion !== '') {
            if (!ValidationHelper::isText($descripcion)) {
                $msj .= 'El descripcion no es válido<br>';
            } else {
                $perfilesDto->setDescripcion($descripcion);
            }
        }

        if ($perfilesDto->getActivo() !== null && trim((string) $perfilesDto->getActivo()) !== '') {
            $perfilesDto->setActivo(strtoupper(trim((string) $perfilesDto->getActivo())));
            if ($perfilesDto->getActivo() !== 'S' && $perfilesDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $perfilesDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertPerfiles($perfilesDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        try {
            $perfilesDto = $this->validatePerfiles($perfilesDto);
            if (is_array($perfilesDto) && $perfilesDto['status'] === 'error') {
                throw new \Exception($perfilesDto['msj']);
            }

            $msj = '';

            if ((string) $perfilesDto->getIdSistema() === '' || (int) $perfilesDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema es requerido<br>';
            }

            if (trim((string) $perfilesDto->getNombrePerfil()) === '') {
                $msj .= 'El nombrePerfil es requerido<br>';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }

            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            $perfilesDto->setActivo('S');

            $perfilesDao = new PerfilesDAO();
            $perfilesDto = $perfilesDao->insertPerfiles($perfilesDto, $connect);
            if ($perfilesDto === '') {
                throw new \Exception('No se pudieron guardar los datos del Perfil');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(5, 'success', 'AGREGAR PERFIL', 'JSON', $perfilesDto, null, null, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar correctamente en bitacora');
            }

            $connect->commit();

            $rspt = ['status' => 'success', 'msj' => 'Registro Exitoso', 'data' => $this->dataToArray($perfilesDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }
        
        return $rspt;
    }

    public function selectPerfiles($perfilesDto, $connect = null, $opts = [])
    {
        $perfilesDto = $this->validatePerfiles($perfilesDto);
        if (is_array($perfilesDto) && $perfilesDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $perfilesDto['msj'], 'data' => null];
        }

        $perfilesDao = new PerfilesDAO();
        $perfilesDto = $perfilesDao->selectPerfiles($perfilesDto, $connect, $opts);

        if ($perfilesDto === '') {
            return ['status' => 'error', 'msj' => 'No se encontraron registros', 'data' => null];
        }

        return ['status' => 'success', 'msj' => 'Consulta exitosa', 'data' => $this->dataToArray($perfilesDto), 'totalCount' => \count($perfilesDto)];
    }

    public function updatePerfiles($perfilesDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        $cveAccion = 6;
        $txtAccion = 'MODIFICACIÓN DEL PERFIL';

        try {
            $perfilesDto = $this->validatePerfiles($perfilesDto);
            if (is_array($perfilesDto) && $perfilesDto['status'] === 'error') {
                throw new \Exception($perfilesDto['msj']);
            }
    
            $msj = '';
    
            if ($perfilesDto->getIdPerfil() === null || (string) $perfilesDto->getIdPerfil() === '') {
                $msj .= 'El idPerfil es requerido<br>';
            }

            $perfilesDao = new PerfilesDAO();

            if ($perfilesDto->getActivo() !== 'N') {
                if ((string) $perfilesDto->getIdSistema() === '' || (int) $perfilesDto->getIdSistema() <= 0) {
                    $msj .= 'El idSistema es requerido<br>';
                }
    
                if (trim((string) $perfilesDto->getNombrePerfil()) === '') {
                    $msj .= 'El nombrePerfil es requerido<br>';
                }
                
                $perfilesDtoTmp = new PerfilesDTO();
                $perfilesDtoTmp->setIdPerfil($perfilesDto->getIdPerfil());
                $perfilesDtoTmp = $perfilesDao->selectPerfiles($perfilesDtoTmp);
                if ($perfilesDtoTmp === '') {
                    throw new \Exception('No se encontro el registro a actualizar');
                }
            } else {
                $cveAccion = 7;
                $txtAccion = 'ELIMINACIÓN DEL PERFIL';
                $perfilesDtoTmp = null;
            }
    
            if ($msj !== '') {
                throw new \Exception($msj);
            }
    
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();
            $perfilesDto = $perfilesDao->updatePerfiles($perfilesDto, $connect);
            if ($perfilesDto === '') {
                throw new \Exception('No se pudo actualizar');
            }

            $extra['table'] = 'perfiles';
            $extra['id'] = $perfilesDto[0]->getIdPerfil();
            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora($cveAccion, 'success', $txtAccion, 'JSON', $perfilesDto, $perfilesDtoTmp, $extra, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }

            $connect->commit();
            $rspt = ['status' => 'success', 'msj' => ($cveAccion == 6 ? 'Actualizado correctamente' : 'Eliminado correctamente'), 'data' => $this->dataToArray($perfilesDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaccion()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
