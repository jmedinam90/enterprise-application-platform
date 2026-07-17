<?php

namespace app\models\dto\menus;

class MenusDTO
{
    private $idMenu;
    private $idSistema;
    private $idMenuPadre;
    private $titulo;
    private $vista;
    private $ruta;
    private $icono;
    private $orden;
    private $esContenedor;
    private $activo;
    private $fechaRegistro;
    private $fechaModificacion;

    public function getIdMenu()
    {
        return $this->idMenu;
    }

    public function setIdMenu($idMenu)
    {
        $this->idMenu = $idMenu;
    }

    public function getIdSistema()
    {
        return $this->idSistema;
    }

    public function setIdSistema($idSistema)
    {
        $this->idSistema = $idSistema;
    }

    public function getIdMenuPadre()
    {
        return $this->idMenuPadre;
    }

    public function setIdMenuPadre($idMenuPadre)
    {
        $this->idMenuPadre = $idMenuPadre;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getVista()
    {
        return $this->vista;
    }

    public function setVista($vista)
    {
        $this->vista = $vista;
    }

    public function getRuta()
    {
        return $this->ruta;
    }

    public function setRuta($ruta)
    {
        $this->ruta = $ruta;
    }

    public function getIcono()
    {
        return $this->icono;
    }

    public function setIcono($icono)
    {
        $this->icono = $icono;
    }

    public function getOrden()
    {
        return $this->orden;
    }

    public function setOrden($orden)
    {
        $this->orden = $orden;
    }

    public function getEsContenedor()
    {
        return $this->esContenedor;
    }

    public function setEsContenedor($esContenedor)
    {
        $this->esContenedor = $esContenedor;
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
            "idMenu" => $this->idMenu,
            "idSistema" => $this->idSistema,
            "idMenuPadre" => $this->idMenuPadre,
            "titulo" => $this->titulo,
            "vista" => $this->vista,
            "ruta" => $this->ruta,
            "icono" => $this->icono,
            "orden" => $this->orden,
            "esContenedor" => $this->esContenedor,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
            "fechaModificacion" => $this->fechaModificacion,
        ];
    }
}
