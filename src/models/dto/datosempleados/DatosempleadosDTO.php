<?php

namespace app\models\dto\datosempleados;

class DatosempleadosDTO
{
    private $idEmpleado;
    private $idPersona;
    private $idAdscripcion;
    private $cveServidorp;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdEmpleado()
    {
        return $this->idEmpleado;
    }

    public function setIdEmpleado($idEmpleado)
    {
        $this->idEmpleado = $idEmpleado;
    }

    public function getIdPersona()
    {
        return $this->idPersona;
    }

    public function setIdPersona($idPersona)
    {
        $this->idPersona = $idPersona;
    }

    public function getIdAdscripcion()
    {
        return $this->idAdscripcion;
    }

    public function setIdAdscripcion($idAdscripcion)
    {
        $this->idAdscripcion = $idAdscripcion;
    }

    public function getCveServidorp()
    {
        return $this->cveServidorp;
    }

    public function setCveServidorp($cveServidorp)
    {
        $this->cveServidorp = $cveServidorp;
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
            "idEmpleado" => $this->idEmpleado,
            "idPersona" => $this->idPersona,
            "idAdscripcion" => $this->idAdscripcion,
            "cveServidorp" => $this->cveServidorp,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
