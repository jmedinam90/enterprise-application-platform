<?php

namespace app\controllers\sistemas;

use app\models\dao\sistemas\SistemasDAO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

use app\models\dao\select\SelectDAO;

class SistemasController
{
    public function __construct() { }

    public function validateSistemas($sistemasDto)
    {
        $msj = '';

        if ($sistemasDto->getIdSistema() !== null && trim((string) $sistemasDto->getIdSistema()) !== '') {
            if (!ValidationHelper::isInt($sistemasDto->getIdSistema()) || (int) $sistemasDto->getIdSistema() <= 0) {
                $msj .= 'El idSistema no es válido<br>';
            } else {
                $sistemasDto->setIdSistema((int) $sistemasDto->getIdSistema());
            }
        }

        $claveSistema = trim((string) $sistemasDto->getClaveSistema());
        if ($claveSistema !== '') {
            if (!ValidationHelper::isText($claveSistema)) {
                $msj .= 'El claveSistema no es válido<br>';
            } else {
                $sistemasDto->setClaveSistema($claveSistema);
            }
        }

        $nombreSistema = trim((string) $sistemasDto->getNombreSistema());
        if ($nombreSistema !== '') {
            if (!ValidationHelper::isText($nombreSistema)) {
                $msj .= 'El nombreSistema no es válido<br>';
            } else {
                $sistemasDto->setNombreSistema($nombreSistema);
            }
        }

        $descripcion = trim((string) $sistemasDto->getDescripcion());
        if ($descripcion !== '') {
            if (!ValidationHelper::isText($descripcion)) {
                $msj .= 'El descripcion no es válido<br>';
            } else {
                $sistemasDto->setDescripcion($descripcion);
            }
        }

        if ($sistemasDto->getActivo() !== null && trim((string) $sistemasDto->getActivo()) !== '') {
            $sistemasDto->setActivo(strtoupper(trim((string) $sistemasDto->getActivo())));
            if ($sistemasDto->getActivo() !== 'S' && $sistemasDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $sistemasDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertSistemas($sistemasDto, $connect = null)
    {
        $sistemasDto = $this->validateSistemas($sistemasDto);
        if (is_array($sistemasDto) && $sistemasDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $sistemasDto['msj'], 'data' => null];
        }

        $msj = '';

        if (trim((string) $sistemasDto->getClaveSistema()) === '') {
            $msj .= 'El claveSistema es requerido<br>';
        }

        if (trim((string) $sistemasDto->getNombreSistema()) === '') {
            $msj .= 'El nombreSistema es requerido<br>';
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj, 'data' => null];
        }

        $sistemasDao = new SistemasDAO();
        $sistemasDto = $sistemasDao->insertSistemas($sistemasDto, $connect);

        if ($sistemasDto === '') {
            return ['status' => 'error', 'msj' => 'No se pudo insertar', 'data' => null];
        }

        return ['status' => 'success', 'msj' => 'Insertado correctamente', 'data' => $this->dataToArray($sistemasDto)];
    }

    public function selectSistemas($sistemasDto, $connect = null, $opts = [])
    {
        $sistemasDto = $this->validateSistemas($sistemasDto);
        if (is_array($sistemasDto) && $sistemasDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $sistemasDto['msj'], 'data' => null];
        }

        $sistemasDao = new SistemasDAO();
        $sistemasDto = $sistemasDao->selectSistemas($sistemasDto, $connect, $opts);

        if ($sistemasDto === '') {
            return ['status' => 'error', 'msj' => 'No se encontraron registros', 'data' => null];
        }

        return ['status' => 'success', 'msj' => 'Consulta exitosa', 'data' => $this->dataToArray($sistemasDto), 'totalCount' => \count($sistemasDto)];
    }

    public function updateSistemas($sistemasDto, $connect = null)
    {
        $sistemasDto = $this->validateSistemas($sistemasDto);
        if (is_array($sistemasDto) && $sistemasDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $sistemasDto['msj'], 'data' => null];
        }

        $msj = '';

        if ($sistemasDto->getIdSistema() === null || (string) $sistemasDto->getIdSistema() === '') {
            $msj .= 'El idSistema es requerido<br>';
        }

        if (trim((string) $sistemasDto->getClaveSistema()) === '') {
            $msj .= 'El claveSistema es requerido<br>';
        }

        if (trim((string) $sistemasDto->getNombreSistema()) === '') {
            $msj .= 'El nombreSistema es requerido<br>';
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj, 'data' => null];
        }

        $sistemasDao = new SistemasDAO();
        $sistemasDto = $sistemasDao->updateSistemas($sistemasDto, $connect);

        if ($sistemasDto === '') {
            return ['status' => 'error', 'msj' => 'No se pudo actualizar', 'data' => null];
        }

        return ['status' => 'success', 'msj' => 'Actualizado correctamente', 'data' => $this->dataToArray($sistemasDto)];
    }

    public function selectSistemasusuario($params, $connect = null)
    {
        $search['fields'] = 'p.idPerfil, p.nombrePerfil, p.idSistema, CONCAT(s.claveSistema, " - ", s.nombreSistema) AS sistema';
        $search['tables'] = 'usuarios_perfiles up INNER JOIN perfiles p ON p.idPerfil = up.idPerfil AND p.activo = "S" INNER JOIN sistemas s ON s.idSistema = p.idSistema AND s.activo = "S"';
        $search['conditions'] = 'up.activo = "S" AND up.idUsuario = :idUsuario';
        $search['bindings'][':idUsuario'] = ['value' => (int) $params['idUsuario'], 'type' => \PDO::PARAM_INT];

        $selectDao = new SelectDAO();
        $rspt = $selectDao->selectDAO($search, $connect);

        if ($rspt['status'] !== 'success' || (int) $rspt['totalCount'] <= 0) {
            return $rspt;
        }

        $sistemas = [];

        for ($i = 0; $i < count($rspt['data']); $i++) {
            $row = $rspt['data'][$i];
            $idSistema = (int) $row['idSistema'];

            if (!isset($sistemas[$idSistema])) {
                $sistemas[$idSistema] = ['idSistema' => $idSistema, 'sistema' => $row['sistema'], 'perfiles' => []];
            }

            $sistemas[$idSistema]['perfiles'][] = ['idPerfil' => (int) $row['idPerfil'], 'nombrePerfil' => $row['nombrePerfil']];
        }

        $rspt['data'] = array_values($sistemas);
        $rspt['totalCount'] = count($rspt['data']);

        return $rspt;
    }
}
