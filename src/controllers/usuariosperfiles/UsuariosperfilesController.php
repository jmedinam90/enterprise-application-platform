<?php

namespace app\controllers\usuariosperfiles;

use app\models\dao\usuariosperfiles\UsuariosperfilesDAO;
use app\models\dto\usuariosperfiles\UsuariosperfilesDTO;
use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;

class UsuariosperfilesController
{
    public function __construct()
    {
    }

    public function validateUsuariosperfiles($usuariosperfilesDto)
    {
        $msj = "";

        if ($usuariosperfilesDto->getIdUsuarioPerfil() !== null && trim((string) $usuariosperfilesDto->getIdUsuarioPerfil()) !== "") {
            if (!ValidationHelper::isInt($usuariosperfilesDto->getIdUsuarioPerfil()) || (int) $usuariosperfilesDto->getIdUsuarioPerfil() <= 0) {
                $msj .= "El idUsuarioPerfil no es válido<br>";
            } else {
                $usuariosperfilesDto->setIdUsuarioPerfil((int) $usuariosperfilesDto->getIdUsuarioPerfil());
            }
        }

        if ($usuariosperfilesDto->getIdUsuario() !== null && trim((string) $usuariosperfilesDto->getIdUsuario()) !== "") {
            if (!ValidationHelper::isInt($usuariosperfilesDto->getIdUsuario()) || (int) $usuariosperfilesDto->getIdUsuario() <= 0) {
                $msj .= "El idUsuario no es válido<br>";
            } else {
                $usuariosperfilesDto->setIdUsuario((int) $usuariosperfilesDto->getIdUsuario());
            }
        }

        if ($usuariosperfilesDto->getIdPerfil() !== null && trim((string) $usuariosperfilesDto->getIdPerfil()) !== "") {
            if (!ValidationHelper::isInt($usuariosperfilesDto->getIdPerfil()) || (int) $usuariosperfilesDto->getIdPerfil() <= 0) {
                $msj .= "El idPerfil no es válido<br>";
            } else {
                $usuariosperfilesDto->setIdPerfil((int) $usuariosperfilesDto->getIdPerfil());
            }
        }

        if ($usuariosperfilesDto->getActivo() !== null && trim((string) $usuariosperfilesDto->getActivo()) !== "") {
            $usuariosperfilesDto->setActivo(strtoupper(trim((string) $usuariosperfilesDto->getActivo())));
            if ($usuariosperfilesDto->getActivo() !== "S" && $usuariosperfilesDto->getActivo() !== "N") {
                $msj .= "El activo no es válido<br>";
            }
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj];
        }

        return $usuariosperfilesDto;
    }

    private function dataToArray($data)
    {
        $controllerHelper = new ControllerHelper();
        return $controllerHelper->dataToArray($data);
    }

    public function insertUsuariosperfiles($usuariosperfilesDto, $connect = null)
    {
        $usuariosperfilesDto = $this->validateUsuariosperfiles($usuariosperfilesDto);
        if (is_array($usuariosperfilesDto) && $usuariosperfilesDto["status"] === "error") {
            return ["status" => "error", "msj" => $usuariosperfilesDto["msj"], "data" => null];
        }

        $msj = "";

        if ((string) $usuariosperfilesDto->getIdUsuario() === "" || (int) $usuariosperfilesDto->getIdUsuario() <= 0) {
            $msj .= "El idUsuario es requerido<br>";
        }

        if ((string) $usuariosperfilesDto->getIdPerfil() === "" || (int) $usuariosperfilesDto->getIdPerfil() <= 0) {
            $msj .= "El idPerfil es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $usuariosperfilesDao = new UsuariosperfilesDAO();
        $usuariosperfilesDto = $usuariosperfilesDao->insertUsuariosperfiles($usuariosperfilesDto, $connect);

        if ($usuariosperfilesDto === "") {
            return ["status" => "error", "msj" => "No se pudo insertar", "data" => null];
        }

        return ["status" => "success", "msj" => "Insertado correctamente", "data" => $this->dataToArray($usuariosperfilesDto)];
    }

    public function selectUsuariosperfiles($usuariosperfilesDto, $connect = null, $opts = [])
    {
        $usuariosperfilesDto = $this->validateUsuariosperfiles($usuariosperfilesDto);
        if (is_array($usuariosperfilesDto) && $usuariosperfilesDto["status"] === "error") {
            return ["status" => "error", "msj" => $usuariosperfilesDto["msj"], "data" => null];
        }

        $usuariosperfilesDao = new UsuariosperfilesDAO();
        $usuariosperfilesDto = $usuariosperfilesDao->selectUsuariosperfiles($usuariosperfilesDto, $connect, $opts);

        if ($usuariosperfilesDto === "") {
            return ["status" => "error", "msj" => "No se encontraron registros", "data" => null];
        }

        return ["status" => "success", "msj" => "Consulta exitosa", "data" => $this->dataToArray($usuariosperfilesDto), "totalCount" => \count($usuariosperfilesDto)];
    }

    public function updateUsuariosperfiles($usuariosperfilesDto, $connect = null)
    {
        $usuariosperfilesDto = $this->validateUsuariosperfiles($usuariosperfilesDto);
        if (is_array($usuariosperfilesDto) && $usuariosperfilesDto["status"] === "error") {
            return ["status" => "error", "msj" => $usuariosperfilesDto["msj"], "data" => null];
        }

        $msj = "";

        if ($usuariosperfilesDto->getIdUsuarioPerfil() === null || (string) $usuariosperfilesDto->getIdUsuarioPerfil() === "") {
            $msj .= "El idUsuarioPerfil es requerido<br>";
        }

        if ((string) $usuariosperfilesDto->getIdUsuario() === "" || (int) $usuariosperfilesDto->getIdUsuario() <= 0) {
            $msj .= "El idUsuario es requerido<br>";
        }

        if ((string) $usuariosperfilesDto->getIdPerfil() === "" || (int) $usuariosperfilesDto->getIdPerfil() <= 0) {
            $msj .= "El idPerfil es requerido<br>";
        }

        if ($msj !== "") {
            return ["status" => "error", "msj" => $msj, "data" => null];
        }

        $usuariosperfilesDao = new UsuariosperfilesDAO();
        $usuariosperfilesDto = $usuariosperfilesDao->updateUsuariosperfiles($usuariosperfilesDto, $connect);

        if ($usuariosperfilesDto === "") {
            return ["status" => "error", "msj" => "No se pudo actualizar", "data" => null];
        }

        return ["status" => "success", "msj" => "Actualizado correctamente", "data" => $this->dataToArray($usuariosperfilesDto)];
    }
}
