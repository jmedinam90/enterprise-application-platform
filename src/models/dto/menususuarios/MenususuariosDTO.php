<?php

namespace app\models\dto\menususuarios;

class MenususuariosDTO
{
    private $idMenuUsuario;
    private $idUsuario;
    private $idPerfil;
    private $idMenu;
    private $cvePermiso;
    private $permitido;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdMenuUsuario()
    {
        return $this->idMenuUsuario;
    }

    public function setIdMenuUsuario($idMenuUsuario)
    {
        $this->idMenuUsuario = $idMenuUsuario;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function getIdPerfil()
    {
        return $this->idPerfil;
    }

    public function setIdPerfil($idPerfil)
    {
        $this->idPerfil = $idPerfil;
    }

    public function getIdMenu()
    {
        return $this->idMenu;
    }

    public function setIdMenu($idMenu)
    {
        $this->idMenu = $idMenu;
    }

    public function getCvePermiso()
    {
        return $this->cvePermiso;
    }

    public function setCvePermiso($cvePermiso)
    {
        $this->cvePermiso = $cvePermiso;
    }

    public function getPermitido()
    {
        return $this->permitido;
    }

    public function setPermitido($permitido)
    {
        $this->permitido = $permitido;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
    }

    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro($fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
    }

    public function getFechaModificacion()
    {
        return $this->fechaModificacion;
    }

    public function setFechaModificacion($fechaModificacion)
    {
        $this->fechaModificacion = $fechaModificacion;
    }

    public function toArray()
    {
        return [
            "idMenuUsuario" => $this->idMenuUsuario,
            "idUsuario" => $this->idUsuario,
            "idPerfil" => $this->idPerfil,
            "idMenu" => $this->idMenu,
            "cvePermiso" => $this->cvePermiso,
            "permitido" => $this->permitido,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
