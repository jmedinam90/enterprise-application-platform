<?php

namespace app\controllers\datosempleados;

use app\models\dao\datosempleados\DatosempleadosDAO;
use app\models\dto\datosempleados\DatosempleadosDTO;
use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

class DatosempleadosController
{
    public function __construct()
    {
    }

    public function validateDatosempleados($datosempleadosDto)
    {
        $msj = "";

        if ($datosempleadosDto->getIdEmpleado() !== null && trim((string) $datosempleadosDto->getIdEmpleado()) !== "") {
            if (!ValidationHelper::isInt($datosempleadosDto->getIdEmpleado()) || (int) $datosempleadosDto->getIdEmpleado() <= 0) {
                $msj .= "El idEmpleado no es válido<br>";
            } else {
                $datosempleadosDto->setIdEmpleado((int) $datosempleadosDto->getIdEmpleado());
            }
        }

        if ($datosempleadosDto->getIdPersona() !== null && trim((string) $datosempleadosDto->getIdPersona()) !== "") {
            if (!ValidationHelper::isInt($datosempleadosDto->getIdPersona()) || (int) $datosempleadosDto->getIdPersona() <= 0) {
                $msj .= "El idPersona no es válido<br>";
            } else {
                $datosempleadosDto->setIdPersona((int) $datosempleadosDto->getIdPersona());
            }
        }

        if ($datosempleadosDto->getIdAdscripcion() !== null && trim((string) $datosempleadosDto->getIdAdscripcion()) !== "") {
            if (!ValidationHelper::isInt($datosempleadosDto->getIdAdscripcion()) || (int) $datosempleadosDto->getIdAdscripcion() <= 0) {
                $msj .= "El idAdscripcion no es válido<br>";
            } else {
                $datosempleadosDto->setIdAdscripcion((int) $datosempleadosDto->getIdAdscripcion());
            }
        }

        $cveServidorp = trim((string) $datosempleadosDto->getCveServidorp());
        if ($cveServidorp !== "") {
            if (!ValidationHelper::isText($cveServidorp)) {
                $msj .= "El cveServidorp no es válido<br>";
            } else {
                $datosempleadosDto->setCveServidorp($cveServidorp);
            }
        }

        if ($datosempleadosDto->getActivo() !== null && trim((string) $datosempleadosDto->getActivo()) !== "") {
            $datosempleadosDto->setActivo(strtoupper(trim((string) $datosempleadosDto->getActivo())));
            if ($datosempleadosDto->getActivo() !== "S" && $datosempleadosDto->getActivo() !== "N") {
                $msj .= "El activo no es válido<br>";
            }
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj];
        }

        return $datosempleadosDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertDatosempleados($datosempleadosDto, $connect = null)
    {
        $datosempleadosDto = $this->validateDatosempleados($datosempleadosDto);
        if (is_array($datosempleadosDto) && $datosempleadosDto["status"] === "error") {
            return ["status" => "error", "msj" => $datosempleadosDto["msj"], "data" => null];
        }

        $msj = "";

        if ((string) $datosempleadosDto->getIdPersona() === "" || (int) $datosempleadosDto->getIdPersona() <= 0) {
            $msj .= "El idPersona es requerido<br>";
        }

        if ((string) $datosempleadosDto->getIdAdscripcion() === "" || (int) $datosempleadosDto->getIdAdscripcion() <= 0) {
            $msj .= "El idAdscripcion es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $datosempleadosDao = new DatosempleadosDAO();
        $datosempleadosDto = $datosempleadosDao->insertDatosempleados($datosempleadosDto, $connect);

        if ($datosempleadosDto === "") {
            return ["status" => "error", "msj" => "No se pudo insertar", "data" => null];
        }

        return ["status" => "success", "msj" => "Insertado correctamente", "data" => $this->dataToArray($datosempleadosDto)];
    }

    public function selectDatosempleados($datosempleadosDto, $connect = null, $opts = [])
    {
        $datosempleadosDto = $this->validateDatosempleados($datosempleadosDto);
        if (is_array($datosempleadosDto) && $datosempleadosDto["status"] === "error") {
            return ["status" => "error", "msj" => $datosempleadosDto["msj"], "data" => null];
        }

        $datosempleadosDao = new DatosempleadosDAO();
        $datosempleadosDto = $datosempleadosDao->selectDatosempleados($datosempleadosDto, $connect, $opts);

        if ($datosempleadosDto === "") {
            return ["status" => "error", "msj" => "No se encontraron registros", "data" => null];
        }

        return ["status" => "success", "msj" => "Consulta exitosa", "data" => $this->dataToArray($datosempleadosDto), "totalCount" => \count($datosempleadosDto)];
    }

    public function updateDatosempleados($datosempleadosDto, $connect = null)
    {
        $datosempleadosDto = $this->validateDatosempleados($datosempleadosDto);
        if (is_array($datosempleadosDto) && $datosempleadosDto["status"] === "error") {
            return ["status" => "error", "msj" => $datosempleadosDto["msj"], "data" => null];
        }

        $msj = "";

        if ($datosempleadosDto->getIdEmpleado() === null || (string) $datosempleadosDto->getIdEmpleado() === "") {
            $msj .= "El idEmpleado es requerido<br>";
        }

        if ((string) $datosempleadosDto->getIdPersona() === "" || (int) $datosempleadosDto->getIdPersona() <= 0) {
            $msj .= "El idPersona es requerido<br>";
        }

        if ((string) $datosempleadosDto->getIdAdscripcion() === "" || (int) $datosempleadosDto->getIdAdscripcion() <= 0) {
            $msj .= "El idAdscripcion es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $datosempleadosDao = new DatosempleadosDAO();
        $datosempleadosDto = $datosempleadosDao->updateDatosempleados($datosempleadosDto, $connect);

        if ($datosempleadosDto === "") {
            return ["status" => "error", "msj" => "No se pudo actualizar", "data" => null];
        }

        return ["status" => "success", "msj" => "Actualizado correctamente", "data" => $this->dataToArray($datosempleadosDto)];
    }
}
