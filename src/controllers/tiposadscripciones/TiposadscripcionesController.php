<?php

namespace app\controllers\tiposadscripciones;

use app\models\dao\tiposadscripciones\TiposadscripcionesDAO;
use app\models\dto\tiposadscripciones\TiposadscripcionesDTO;
use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

class TiposadscripcionesController
{
    public function __construct()
    {
    }

    public function validateTiposadscripciones($tiposadscripcionesDto)
    {
        $msj = "";

        $cveTipoAdscripcion = trim((string) $tiposadscripcionesDto->getCveTipoAdscripcion());
        if ($cveTipoAdscripcion !== "") {
            if (!ValidationHelper::isText($cveTipoAdscripcion)) {
                $msj .= "El cveTipoAdscripcion no es válido<br>";
            } else {
                $tiposadscripcionesDto->setCveTipoAdscripcion($cveTipoAdscripcion);
            }
        }

        $desTipoAdscripcion = trim((string) $tiposadscripcionesDto->getDesTipoAdscripcion());
        if ($desTipoAdscripcion !== "") {
            if (!ValidationHelper::isText($desTipoAdscripcion)) {
                $msj .= "El desTipoAdscripcion no es válido<br>";
            } else {
                $tiposadscripcionesDto->setDesTipoAdscripcion($desTipoAdscripcion);
            }
        }

        if ($tiposadscripcionesDto->getActivo() !== null && trim((string) $tiposadscripcionesDto->getActivo()) !== "") {
            $tiposadscripcionesDto->setActivo(strtoupper(trim((string) $tiposadscripcionesDto->getActivo())));
            if ($tiposadscripcionesDto->getActivo() !== "S" && $tiposadscripcionesDto->getActivo() !== "N") {
                $msj .= "El activo no es válido<br>";
            }
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj];
        }

        return $tiposadscripcionesDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertTiposadscripciones($tiposadscripcionesDto, $connect = null)
    {
        $tiposadscripcionesDto = $this->validateTiposadscripciones($tiposadscripcionesDto);
        if (is_array($tiposadscripcionesDto) && $tiposadscripcionesDto["status"] === "error") {
            return ["status" => "error", "msj" => $tiposadscripcionesDto["msj"], "data" => null];
        }

        $msj = "";

        if (trim((string) $tiposadscripcionesDto->getDesTipoAdscripcion()) === "") {
            $msj .= "El desTipoAdscripcion es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $tiposadscripcionesDao = new TiposadscripcionesDAO();
        $tiposadscripcionesDto = $tiposadscripcionesDao->insertTiposadscripciones($tiposadscripcionesDto, $connect);

        if ($tiposadscripcionesDto === "") {
            return ["status" => "error", "msj" => "No se pudo insertar", "data" => null];
        }

        return ["status" => "success", "msj" => "Insertado correctamente", "data" => $this->dataToArray($tiposadscripcionesDto)];
    }

    public function selectTiposadscripciones($tiposadscripcionesDto, $connect = null, $opts = [])
    {
        $tiposadscripcionesDto = $this->validateTiposadscripciones($tiposadscripcionesDto);
        if (is_array($tiposadscripcionesDto) && $tiposadscripcionesDto["status"] === "error") {
            return ["status" => "error", "msj" => $tiposadscripcionesDto["msj"], "data" => null];
        }

        $tiposadscripcionesDao = new TiposadscripcionesDAO();
        $tiposadscripcionesDto = $tiposadscripcionesDao->selectTiposadscripciones($tiposadscripcionesDto, $connect, $opts);

        if ($tiposadscripcionesDto === "") {
            return ["status" => "error", "msj" => "No se encontraron registros", "data" => null];
        }

        return ["status" => "success", "msj" => "Consulta exitosa", "data" => $this->dataToArray($tiposadscripcionesDto), "totalCount" => \count($tiposadscripcionesDto)];
    }

    public function updateTiposadscripciones($tiposadscripcionesDto, $connect = null)
    {
        $tiposadscripcionesDto = $this->validateTiposadscripciones($tiposadscripcionesDto);
        if (is_array($tiposadscripcionesDto) && $tiposadscripcionesDto["status"] === "error") {
            return ["status" => "error", "msj" => $tiposadscripcionesDto["msj"], "data" => null];
        }

        $msj = "";

        if ($tiposadscripcionesDto->getCveTipoAdscripcion() === null || (string) $tiposadscripcionesDto->getCveTipoAdscripcion() === "") {
            $msj .= "El cveTipoAdscripcion es requerido<br>";
        }

        if (trim((string) $tiposadscripcionesDto->getDesTipoAdscripcion()) === "") {
            $msj .= "El desTipoAdscripcion es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $tiposadscripcionesDao = new TiposadscripcionesDAO();
        $tiposadscripcionesDto = $tiposadscripcionesDao->updateTiposadscripciones($tiposadscripcionesDto, $connect);

        if ($tiposadscripcionesDto === "") {
            return ["status" => "error", "msj" => "No se pudo actualizar", "data" => null];
        }

        return ["status" => "success", "msj" => "Actualizado correctamente", "data" => $this->dataToArray($tiposadscripcionesDto)];
    }
}
