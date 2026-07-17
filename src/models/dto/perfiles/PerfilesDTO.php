<?php

namespace app\models\dto\perfiles;

class PerfilesDTO
{
    private $idPerfil;
    private $idSistema;
    private $nombrePerfil;
    private $descripcion;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdPerfil()
    {
        return $this->idPerfil;
    }

    public function setIdPerfil($idPerfil)
    {
        $this->idPerfil = $idPerfil;
    }

    public function getIdSistema()
    {
        return $this->idSistema;
    }

    public function setIdSistema($idSistema)
    {
        $this->idSistema = $idSistema;
    }

    public function getNombrePerfil()
    {
        return $this->nombrePerfil;
    }

    public function setNombrePerfil($nombrePerfil)
    {
        $this->nombrePerfil = $nombrePerfil;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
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
            "idPerfil" => $this->idPerfil,
            "idSistema" => $this->idSistema,
            "nombrePerfil" => $this->nombrePerfil,
            "descripcion" => $this->descripcion,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
