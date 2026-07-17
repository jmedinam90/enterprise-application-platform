<?php

namespace app\models\dto\adscripciones;

class AdscripcionesDTO
{
    private $idAdscripcion;
    private $idAdscripcionPadre;
    private $cveTipoAdscripcion;
    private $nombreAdscripcion;
    private $nomenclatura;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdAdscripcion()
    {
        return $this->idAdscripcion;
    }

    public function setIdAdscripcion($idAdscripcion)
    {
        $this->idAdscripcion = $idAdscripcion;
    }

    public function getIdAdscripcionPadre()
    {
        return $this->idAdscripcionPadre;
    }

    public function setIdAdscripcionPadre($idAdscripcionPadre)
    {
        $this->idAdscripcionPadre = $idAdscripcionPadre;
    }

    public function getCveTipoAdscripcion()
    {
        return $this->cveTipoAdscripcion;
    }

    public function setCveTipoAdscripcion($cveTipoAdscripcion)
    {
        $this->cveTipoAdscripcion = $cveTipoAdscripcion;
    }

    public function getNombreAdscripcion()
    {
        return $this->nombreAdscripcion;
    }

    public function setNombreAdscripcion($nombreAdscripcion)
    {
        $this->nombreAdscripcion = $nombreAdscripcion;
    }

    public function getNomenclatura()
    {
        return $this->nomenclatura;
    }

    public function setNomenclatura($nomenclatura)
    {
        $this->nomenclatura = $nomenclatura;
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
            "idAdscripcion" => $this->idAdscripcion,
            "idAdscripcionPadre" => $this->idAdscripcionPadre,
            "cveTipoAdscripcion" => $this->cveTipoAdscripcion,
            "nombreAdscripcion" => $this->nombreAdscripcion,
            "nomenclatura" => $this->nomenclatura,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
