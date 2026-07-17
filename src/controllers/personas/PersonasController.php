<?php

namespace app\controllers\personas;

use app\models\dao\personas\PersonasDAO;
use app\models\dto\personas\PersonasDTO;
use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

class PersonasController
{
    public function __construct()
    {
    }

    public function validatePersonas($personasDto)
    {
        $msj = "";

        if ($personasDto->getIdPersona() !== null && trim((string) $personasDto->getIdPersona()) !== "") {
            if (!ValidationHelper::isInt($personasDto->getIdPersona()) || (int) $personasDto->getIdPersona() <= 0) {
                $msj .= "El idPersona no es válido<br>";
            } else {
                $personasDto->setIdPersona((int) $personasDto->getIdPersona());
            }
        }

        $nombre = trim((string) $personasDto->getNombre());
        if ($nombre !== "") {
            if (!ValidationHelper::isText($nombre)) {
                $msj .= "El nombre no es válido<br>";
            } else {
                $personasDto->setNombre($nombre);
            }
        }

        $paterno = trim((string) $personasDto->getPaterno());
        if ($paterno !== "") {
            if (!ValidationHelper::isText($paterno)) {
                $msj .= "El paterno no es válido<br>";
            } else {
                $personasDto->setPaterno($paterno);
            }
        }

        $materno = trim((string) $personasDto->getMaterno());
        if ($materno !== "") {
            if (!ValidationHelper::isText($materno)) {
                $msj .= "El materno no es válido<br>";
            } else {
                $personasDto->setMaterno($materno);
            }
        }

        $curp = trim((string) $personasDto->getCurp());
        if ($curp !== "") {
            if (!ValidationHelper::isText($curp)) {
                $msj .= "El curp no es válido<br>";
            } else {
                $personasDto->setCurp($curp);
            }
        }

        $rfc = trim((string) $personasDto->getRfc());
        if ($rfc !== "") {
            if (!ValidationHelper::isText($rfc)) {
                $msj .= "El rfc no es válido<br>";
            } else {
                $personasDto->setRfc($rfc);
            }
        }

        $sexo = trim((string) $personasDto->getSexo());
        if ($sexo !== "") {
            if (!ValidationHelper::isText($sexo)) {
                $msj .= "El sexo no es válido<br>";
            } else {
                $personasDto->setSexo($sexo);
            }
        }

        if ($personasDto->getFechaNacimiento() !== null && trim((string) $personasDto->getFechaNacimiento()) !== "") {
            $personasDto->setFechaNacimiento(trim((string) $personasDto->getFechaNacimiento()));
            if (!ValidationHelper::isDateTime($personasDto->getFechaNacimiento())) {
                $msj .= "El fechaNacimiento no es válido<br>";
            }
        }

        $correo = trim((string) $personasDto->getCorreo());
        if ($correo !== "") {
            if (!ValidationHelper::isText($correo)) {
                $msj .= "El correo no es válido<br>";
            } else {
                $personasDto->setCorreo($correo);
            }
        }

        $telefono = trim((string) $personasDto->getTelefono());
        if ($telefono !== "") {
            if (!ValidationHelper::isText($telefono)) {
                $msj .= "El telefono no es válido<br>";
            } else {
                $personasDto->setTelefono($telefono);
            }
        }

        $origenSistemas = trim((string) $personasDto->getOrigenSistemas());
        if ($origenSistemas !== "") {
            if (!ValidationHelper::isText($origenSistemas)) {
                $msj .= "El origenSistemas no es válido<br>";
            } else {
                $personasDto->setOrigenSistemas($origenSistemas);
            }
        }

        if ($personasDto->getActivo() !== null && trim((string) $personasDto->getActivo()) !== "") {
            $personasDto->setActivo(strtoupper(trim((string) $personasDto->getActivo())));
            if ($personasDto->getActivo() !== "S" && $personasDto->getActivo() !== "N") {
                $msj .= "El activo no es válido<br>";
            }
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj];
        }

        return $personasDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertPersonas($personasDto, $connect = null)
    {
        $personasDto = $this->validatePersonas($personasDto);
        if (is_array($personasDto) && $personasDto["status"] === "error") {
            return ["status" => "error", "msj" => $personasDto["msj"], "data" => null];
        }

        $msj = "";

        if (trim((string) $personasDto->getNombre()) === "") {
            $msj .= "El nombre es requerido<br>";
        }

        if (trim((string) $personasDto->getPaterno()) === "") {
            $msj .= "El paterno es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $personasDao = new PersonasDAO();
        $personasDto = $personasDao->insertPersonas($personasDto, $connect);

        if ($personasDto === "") {
            return ["status" => "error", "msj" => "No se pudo insertar", "data" => null];
        }

        return ["status" => "success", "msj" => "Insertado correctamente", "data" => $this->dataToArray($personasDto)];
    }

    public function selectPersonas($personasDto, $connect = null, $opts = [])
    {
        $personasDto = $this->validatePersonas($personasDto);
        if (is_array($personasDto) && $personasDto["status"] === "error") {
            return ["status" => "error", "msj" => $personasDto["msj"], "data" => null];
        }

        $personasDao = new PersonasDAO();
        $personasDto = $personasDao->selectPersonas($personasDto, $connect, $opts);

        if ($personasDto === "") {
            return ["status" => "error", "msj" => "No se encontraron registros", "data" => null];
        }

        return ["status" => "success", "msj" => "Consulta exitosa", "data" => $this->dataToArray($personasDto), "totalCount" => \count($personasDto)];
    }

    public function updatePersonas($personasDto, $connect = null)
    {
        $personasDto = $this->validatePersonas($personasDto);
        if (is_array($personasDto) && $personasDto["status"] === "error") {
            return ["status" => "error", "msj" => $personasDto["msj"], "data" => null];
        }

        $msj = "";

        if ($personasDto->getIdPersona() === null || (string) $personasDto->getIdPersona() === "") {
            $msj .= "El idPersona es requerido<br>";
        }

        if (trim((string) $personasDto->getNombre()) === "") {
            $msj .= "El nombre es requerido<br>";
        }

        if (trim((string) $personasDto->getPaterno()) === "") {
            $msj .= "El paterno es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $personasDao = new PersonasDAO();
        $personasDto = $personasDao->updatePersonas($personasDto, $connect);

        if ($personasDto === "") {
            return ["status" => "error", "msj" => "No se pudo actualizar", "data" => null];
        }

        return ["status" => "success", "msj" => "Actualizado correctamente", "data" => $this->dataToArray($personasDto)];
    }
}
