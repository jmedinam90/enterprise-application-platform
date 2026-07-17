<?php

namespace app\controllers\adscripciones;

use app\models\dao\adscripciones\AdscripcionesDAO;
use app\models\dto\adscripciones\AdscripcionesDTO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

use app\config\database\DatabaseConnection;
use app\controllers\bitacoramovimientos\BitacoramovimientosController;

class AdscripcionesController
{
    public function __construct() {}

    public function validateAdscripciones($adscripcionesDto)
    {
        $msj = '';

        if ($adscripcionesDto->getIdAdscripcion() !== null && trim((string) $adscripcionesDto->getIdAdscripcion()) !== '') {
            if (!ValidationHelper::isInt($adscripcionesDto->getIdAdscripcion()) || (int) $adscripcionesDto->getIdAdscripcion() <= 0) {
                $msj .= 'El idAdscripcion no es válido<br>';
            } else {
                $adscripcionesDto->setIdAdscripcion((int) $adscripcionesDto->getIdAdscripcion());
            }
        }

        if ($adscripcionesDto->getIdAdscripcionPadre() !== null && trim((string) $adscripcionesDto->getIdAdscripcionPadre()) !== '') {
            if (!ValidationHelper::isInt($adscripcionesDto->getIdAdscripcionPadre()) || (int) $adscripcionesDto->getIdAdscripcionPadre() <= 0) {
                $msj .= 'El idAdscripcionPadre no es válido<br>';
            } else {
                $adscripcionesDto->setIdAdscripcionPadre((int) $adscripcionesDto->getIdAdscripcionPadre());
            }
        }

        if ($adscripcionesDto->getCveTipoAdscripcion() !== null && trim((string) $adscripcionesDto->getCveTipoAdscripcion()) !== '') {
            if (!ValidationHelper::isInt($adscripcionesDto->getCveTipoAdscripcion()) || (int) $adscripcionesDto->getCveTipoAdscripcion() <= 0) {
                $msj .= 'El cveTipoAdscripcion no es válido<br>';
            } else {
                $adscripcionesDto->setCveTipoAdscripcion((int) $adscripcionesDto->getCveTipoAdscripcion());
            }
        }

        $nombreAdscripcion = trim((string) $adscripcionesDto->getNombreAdscripcion());
        if ($nombreAdscripcion !== '') {
            if (!ValidationHelper::isText($nombreAdscripcion)) {
                $msj .= 'El nombreAdscripcion no es válido<br>';
            } else {
                $adscripcionesDto->setNombreAdscripcion($nombreAdscripcion);
            }
        }

        $nomenclatura = trim((string) $adscripcionesDto->getNomenclatura());
        if ($nomenclatura !== '') {
            if (!ValidationHelper::isText($nomenclatura)) {
                $msj .= 'El nomenclatura no es válido<br>';
            } else {
                $adscripcionesDto->setNomenclatura($nomenclatura);
            }
        }

        if ($adscripcionesDto->getActivo() !== null && trim((string) $adscripcionesDto->getActivo()) !== '') {
            $adscripcionesDto->setActivo(strtoupper(trim((string) $adscripcionesDto->getActivo())));
            if ($adscripcionesDto->getActivo() !== 'S' && $adscripcionesDto->getActivo() !== 'N') {
                $msj .= 'El activo no es válido<br>';
            }
        }

        if ($msj !== '') {
            return ['status' => 'error', 'msj' => $msj];
        }

        return $adscripcionesDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function guardarAdscripcion($adscripcionesDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        try {
            $adscripcionesDto = $this->validateAdscripciones($adscripcionesDto);
            if (is_array($adscripcionesDto) && $adscripcionesDto['status'] === 'error') {
                throw new \Exception($adscripcionesDto['msj']);
            }

            $msj = '';

            if ((string) $adscripcionesDto->getCveTipoAdscripcion() === '' || (int) $adscripcionesDto->getCveTipoAdscripcion() <= 0) {
                $msj .= 'El Tipo de Adscripcion es requerido<br>';
            }

            if (trim((string) $adscripcionesDto->getNombreAdscripcion()) === '') {
                $msj .= 'El Nombre de la Adscripción es requerida<br>';
            }

            if (trim((string) $adscripcionesDto->getNomenclatura()) === '') {
                $msj .= 'La Nomenclatura es requerida<br>';
            }

            if ($msj !== '') {
                throw new \Exception($msj);
            }

            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();
            
            $adscripcionesDto->setActivo('S');

            $adscripcionesDao = new AdscripcionesDAO();
            $adscripcionesDto = $adscripcionesDao->insertAdscripciones($adscripcionesDto, $connect);
            if ($adscripcionesDto === '') {
                throw new \Exception('No se pudieron guardar los datos de la Adscripción');
            }

            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(3, 'success', 'AGREGAR ADSCRIPCIÓN', 'JSON', $adscripcionesDto, null, null, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se guardo correctamente en bitacora');
            }

            $connect->commit();

            $rspt = ['status' => 'success', 'msj' => 'Registro Exitoso', 'data' => $this->dataToArray($adscripcionesDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectAdscripciones($adscripcionesDto, $connect = null, $opts = [])
    {
        $adscripcionesDto = $this->validateAdscripciones($adscripcionesDto);
        if (is_array($adscripcionesDto) && $adscripcionesDto['status'] === 'error') {
            return ['status' => 'error', 'msj' => $adscripcionesDto['msj'], 'data' => null];
        }

        $adscripcionesDao = new AdscripcionesDAO();
        $adscripcionesDto = $adscripcionesDao->selectAdscripciones($adscripcionesDto, $connect, $opts);

        if ($adscripcionesDto === '') {
            return ['status' => 'error', 'msj' => 'No se encontraron registros', 'data' => null];
        }

        $adscripcionesDto = $this->dataToArray($adscripcionesDto);
        for ($i = 0; $i < count($adscripcionesDto); $i++) {
            if ($adscripcionesDto[$i]['idAdscripcionPadre'] !== null && $adscripcionesDto[$i]['idAdscripcionPadre'] !== '') {
                $padreDto = new AdscripcionesDTO();
                $padreDto->setIdAdscripcion($adscripcionesDto[$i]['idAdscripcionPadre']);
                $padreDto->setActivo('S');
                $padreDto = $adscripcionesDao->selectAdscripciones($padreDto, $connect);
                if ($padreDto !== '') {
                    $adscripcionesDto[$i]['nombrePadre'] = $padreDto[0]->getNombreAdscripcion();
                } else {
                    $adscripcionesDto[$i]['nombrePadre'] = '';
                }
            }
        }

        return ['status' => 'success', 'msj' => 'Consulta exitosa', 'data' => $adscripcionesDto, 'totalCount' => \count($adscripcionesDto)];
    }

    public function updateAdscripciones($adscripcionesDto, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        try {
            $adscripcionesDto = $this->validateAdscripciones($adscripcionesDto);
            if (is_array($adscripcionesDto) && $adscripcionesDto['status'] === 'error') {
                throw new \Exception($adscripcionesDto['msj']);
            }
    
            $msj = '';
    
            if ($adscripcionesDto->getIdAdscripcion() === null || (string) $adscripcionesDto->getIdAdscripcion() === '') {
                $msj .= 'El idAdscripcion es requerido<br>';
            }
            if ($adscripcionesDto->getActivo() !== 'N') {
                if ((string) $adscripcionesDto->getCveTipoAdscripcion() === '' || (int) $adscripcionesDto->getCveTipoAdscripcion() <= 0) {
                    $msj .= 'El cveTipoAdscripcion es requerido<br>';
                }
        
                if (trim((string) $adscripcionesDto->getNombreAdscripcion()) === '') {
                    $msj .= 'El nombreAdscripcion es requerido<br>';
                }
            }
    
            if ($msj !== '') {
                throw new \Exception($msj);
            }
    
            $adscripcionesDao = new AdscripcionesDAO();
            $adscripcionesDtoTmp = new AdscripcionesDTO();
            $adscripcionesDtoTmp->setIdAdscripcion($adscripcionesDto->getIdAdscripcion());
            $adscripcionesDtoTmp = $adscripcionesDao->selectAdscripciones($adscripcionesDtoTmp);
            if ($adscripcionesDtoTmp === '') {
                throw new \Exception('No se encontro el registro a actualizar');
            }
            
            $db = new DatabaseConnection();
            $connect = $db->connection();
            $connect->beginTransaction();

            $adscripcionesDto = $adscripcionesDao->updateAdscripciones($adscripcionesDto, $connect);
            if ($adscripcionesDto === '') {
                throw new \Exception('No se pudo realizar la actualización de la adscripción');
            }

            $extra['table'] = 'adscripciones';
            $extra['id'] = $adscripcionesDto[0]->getIdAdscripcion();
            $bitacoraCtrl = new BitacoramovimientosController();
            $rsptBitacora = $bitacoraCtrl->agregarBitacora(4, 'success', 'MODIFICACIÓN DE ADSCRIPCIÓN', 'JSON', $adscripcionesDto, $adscripcionesDtoTmp, $extra, true, $connect);
            if ($rsptBitacora === '') {
                throw new \Exception('No se pudo guardar en bitacora');
            }
            
            $connect->commit();

            $rspt = ['status' => 'success', 'msj' => 'Actualizado correctamente', 'data' => $this->dataToArray($adscripcionesDto)];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaccion()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
