<?php

namespace app\models\dto\usuarios;

class UsuariosDTO
{
    private $idUsuario;
    private $idPersona;
    private $usuario;
    private $passwd;
    private $intentosFallidos;
    private $bloqueado;
    private $bloqueadoHasta;
    private $ultimoLogin;
    private $habilitado;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function getIdPersona()
    {
        return $this->idPersona;
    }

    public function setIdPersona($idPersona)
    {
        $this->idPersona = $idPersona;
    }

    public function getUsuario()
    {
        return $this->usuario;
    }

    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }

    public function getPasswd()
    {
        return $this->passwd;
    }

    public function setPasswd($passwd)
    {
        $this->passwd = $passwd;
    }

    public function getIntentosFallidos()
    {
        return $this->intentosFallidos;
    }

    public function setIntentosFallidos($intentosFallidos)
    {
        $this->intentosFallidos = $intentosFallidos;
    }

    public function getBloqueado()
    {
        return $this->bloqueado;
    }

    public function setBloqueado($bloqueado)
    {
        $this->bloqueado = $bloqueado;
    }

    public function getBloqueadoHasta()
    {
        return $this->bloqueadoHasta;
    }

    public function setBloqueadoHasta($bloqueadoHasta)
    {
        $this->bloqueadoHasta = $bloqueadoHasta;
    }

    public function getUltimoLogin()
    {
        return $this->ultimoLogin;
    }

    public function setUltimoLogin($ultimoLogin)
    {
        $this->ultimoLogin = $ultimoLogin;
    }

    public function getHabilitado()
    {
        return $this->habilitado;
    }

    public function setHabilitado($habilitado)
    {
        $this->habilitado = $habilitado;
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
            "idUsuario" => $this->idUsuario,
            "idPersona" => $this->idPersona,
            "usuario" => $this->usuario,
            "passwd" => $this->passwd,
            "intentosFallidos" => $this->intentosFallidos,
            "bloqueado" => $this->bloqueado,
            "bloqueadoHasta" => $this->bloqueadoHasta,
            "ultimoLogin" => $this->ultimoLogin,
            "habilitado" => $this->habilitado,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
