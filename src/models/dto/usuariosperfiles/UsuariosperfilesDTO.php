<?php

namespace app\models\dto\usuariosperfiles;

class UsuariosperfilesDTO
{
    private $idUsuarioPerfil;
    private $idUsuario;
    private $idPerfil;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdUsuarioPerfil()
    {
        return $this->idUsuarioPerfil;
    }

    public function setIdUsuarioPerfil($idUsuarioPerfil)
    {
        $this->idUsuarioPerfil = $idUsuarioPerfil;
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
            "idUsuarioPerfil" => $this->idUsuarioPerfil,
            "idUsuario" => $this->idUsuario,
            "idPerfil" => $this->idPerfil,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
