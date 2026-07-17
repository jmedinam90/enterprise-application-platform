<?php

namespace app\models\dto\menusperfiles;

class MenusperfilesDTO
{
    private $idMenuPerfil;
    private $idPerfil;
    private $idMenu;
    private $cvePermiso;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdMenuPerfil()
    {
        return $this->idMenuPerfil;
    }

    public function setIdMenuPerfil($idMenuPerfil)
    {
        $this->idMenuPerfil = $idMenuPerfil;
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
            "idMenuPerfil" => $this->idMenuPerfil,
            "idPerfil" => $this->idPerfil,
            "idMenu" => $this->idMenu,
            "cvePermiso" => $this->cvePermiso,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
