<?php

namespace app\models\dto\tiposadscripciones;

class TiposadscripcionesDTO
{
    private $cveTipoAdscripcion;
    private $desTipoAdscripcion;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getCveTipoAdscripcion()
    {
        return $this->cveTipoAdscripcion;
    }

    public function setCveTipoAdscripcion($cveTipoAdscripcion)
    {
        $this->cveTipoAdscripcion = $cveTipoAdscripcion;
    }

    public function getDesTipoAdscripcion()
    {
        return $this->desTipoAdscripcion;
    }

    public function setDesTipoAdscripcion($desTipoAdscripcion)
    {
        $this->desTipoAdscripcion = $desTipoAdscripcion;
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
            "cveTipoAdscripcion" => $this->cveTipoAdscripcion,
            "desTipoAdscripcion" => $this->desTipoAdscripcion,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
