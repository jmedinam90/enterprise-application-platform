<?php

namespace app\models\dto\sistemas;

class SistemasDTO
{
    private $idSistema;
    private $claveSistema;
    private $nombreSistema;
    private $descripcion;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdSistema()
    {
        return $this->idSistema;
    }

    public function setIdSistema($idSistema)
    {
        $this->idSistema = $idSistema;
    }

    public function getClaveSistema()
    {
        return $this->claveSistema;
    }

    public function setClaveSistema($claveSistema)
    {
        $this->claveSistema = $claveSistema;
    }

    public function getNombreSistema()
    {
        return $this->nombreSistema;
    }

    public function setNombreSistema($nombreSistema)
    {
        $this->nombreSistema = $nombreSistema;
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
            "idSistema" => $this->idSistema,
            "claveSistema" => $this->claveSistema,
            "nombreSistema" => $this->nombreSistema,
            "descripcion" => $this->descripcion,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
