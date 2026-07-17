<?php

namespace app\models\dto\personas;

class PersonasDTO
{
    private $idPersona;
    private $nombre;
    private $paterno;
    private $materno;
    private $curp;
    private $rfc;
    private $sexo;
    private $fechaNacimiento;
    private $correo;
    private $telefono;
    private $origenSistemas;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdPersona()
    {
        return $this->idPersona;
    }

    public function setIdPersona($idPersona)
    {
        $this->idPersona = $idPersona;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getPaterno()
    {
        return $this->paterno;
    }

    public function setPaterno($paterno)
    {
        $this->paterno = $paterno;
    }

    public function getMaterno()
    {
        return $this->materno;
    }

    public function setMaterno($materno)
    {
        $this->materno = $materno;
    }

    public function getCurp()
    {
        return $this->curp;
    }

    public function setCurp($curp)
    {
        $this->curp = $curp;
    }

    public function getRfc()
    {
        return $this->rfc;
    }

    public function setRfc($rfc)
    {
        $this->rfc = $rfc;
    }

    public function getSexo()
    {
        return $this->sexo;
    }

    public function setSexo($sexo)
    {
        $this->sexo = $sexo;
    }

    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function getOrigenSistemas()
    {
        return $this->origenSistemas;
    }

    public function setOrigenSistemas($origenSistemas)
    {
        $this->origenSistemas = $origenSistemas;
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
            "idPersona" => $this->idPersona,
            "nombre" => $this->nombre,
            "paterno" => $this->paterno,
            "materno" => $this->materno,
            "curp" => $this->curp,
            "rfc" => $this->rfc,
            "sexo" => $this->sexo,
            "fechaNacimiento" => $this->fechaNacimiento,
            "correo" => $this->correo,
            "telefono" => $this->telefono,
            "origenSistemas" => $this->origenSistemas,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
