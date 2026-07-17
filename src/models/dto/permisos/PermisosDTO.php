<?php

namespace app\models\dto\permisos;

class PermisosDTO
{
    private $cvePermiso;
    private $insertar;
    private $consultar;
    private $actualizar;
    private $eliminar;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getCvePermiso()
    {
        return $this->cvePermiso;
    }

    public function setCvePermiso($cvePermiso)
    {
        $this->cvePermiso = $cvePermiso;
    }

    public function getInsertar()
    {
        return $this->insertar;
    }

    public function setInsertar($insertar)
    {
        $this->insertar = $insertar;
    }

    public function getConsultar()
    {
        return $this->consultar;
    }

    public function setConsultar($consultar)
    {
        $this->consultar = $consultar;
    }

    public function getActualizar()
    {
        return $this->actualizar;
    }

    public function setActualizar($actualizar)
    {
        $this->actualizar = $actualizar;
    }

    public function getEliminar()
    {
        return $this->eliminar;
    }

    public function setEliminar($eliminar)
    {
        $this->eliminar = $eliminar;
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
            "cvePermiso" => $this->cvePermiso,
            "insertar" => $this->insertar,
            "consultar" => $this->consultar,
            "actualizar" => $this->actualizar,
            "eliminar" => $this->eliminar,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
