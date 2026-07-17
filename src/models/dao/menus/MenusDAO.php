<?php

namespace app\models\dao\menus;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\menus\MenusDTO;

class MenusDAO
{
    private $cnx;
    private $db;

    public function __construct()
    {
        $this->db = new DatabaseConnection();
    }

    private function getConnection($connect = null)
    {
        if ($connect !== null) {
            return [$connect, false];
        }
        return [$this->db->connection(), true];
    }

    private function releaseConnection($isOwned)
    {
        if ($isOwned) {
            $this->cnx = null;
        }
    }

    public function insertMenus($menusDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];
        
        $items = "";
        $values = "";
        if ($menusDto->getIdSistema() !== null && $menusDto->getIdSistema() !== "") {
            $items .= "idSistema";
            $values .= ":idSistema";
            $params[":idSistema"] = [$menusDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($menusDto->getIdMenuPadre() !== null && $menusDto->getIdMenuPadre() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "idMenuPadre";
            $values .= ":idMenuPadre";
            $params[":idMenuPadre"] = [$menusDto->getIdMenuPadre(), \PDO::PARAM_INT];
        }

        if ($menusDto->getTitulo() !== null && $menusDto->getTitulo() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "titulo";
            $values .= ":titulo";
            $params[":titulo"] = [$menusDto->getTitulo(), \PDO::PARAM_STR];
        }

        if ($menusDto->getVista() !== null && $menusDto->getVista() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "vista";
            $values .= ":vista";
            $params[":vista"] = [$menusDto->getVista(), \PDO::PARAM_STR];
        }

        if ($menusDto->getRuta() !== null && $menusDto->getRuta() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "ruta";
            $values .= ":ruta";
            $params[":ruta"] = [$menusDto->getRuta(), \PDO::PARAM_STR];
        }

        if ($menusDto->getIcono() !== null && $menusDto->getIcono() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "icono";
            $values .= ":icono";
            $params[":icono"] = [$menusDto->getIcono(), \PDO::PARAM_STR];
        }

        if ($menusDto->getOrden() !== null && $menusDto->getOrden() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "orden";
            $values .= ":orden";
            $params[":orden"] = [$menusDto->getOrden(), \PDO::PARAM_INT];
        }

        if ($menusDto->getEsContenedor() !== null && $menusDto->getEsContenedor() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "esContenedor";
            $values .= ":esContenedor";
            $params[":esContenedor"] = [$menusDto->getEsContenedor(), \PDO::PARAM_STR];
        }

        if ($menusDto->getActivo() !== null && $menusDto->getActivo() !== "") {
            if ($items !== "") {
                $items .= ", ";
                $values .= ", ";
            }
            $items .= "activo";
            $values .= ":activo";
            $params[":activo"] = [$menusDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO menus (" . $items . ") VALUES (" . $values . ")";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenusDTO();
            $tmpDto->setIdMenu((int) $this->cnx->lastInsertId());

            $tmp = $this->selectMenus($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectMenus($menusDto, $connect = null, $opts = [], $fields = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($menusDto->getIdMenu() !== null && $menusDto->getIdMenu() !== "") {
            $where[] = "idMenu = :idMenu";
            $params[":idMenu"] = [$menusDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menusDto->getIdSistema() !== null && $menusDto->getIdSistema() !== "") {
            $where[] = "idSistema = :idSistema";
            $params[":idSistema"] = [$menusDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($menusDto->getIdMenuPadre() !== null && $menusDto->getIdMenuPadre() !== "") {
            $where[] = "idMenuPadre = :idMenuPadre";
            $params[":idMenuPadre"] = [$menusDto->getIdMenuPadre(), \PDO::PARAM_INT];
        }

        if ($menusDto->getTitulo() !== null && $menusDto->getTitulo() !== "") {
            $where[] = "titulo = :titulo";
            $params[":titulo"] = [$menusDto->getTitulo(), \PDO::PARAM_STR];
        }

        if ($menusDto->getVista() !== null && $menusDto->getVista() !== "") {
            $where[] = "vista = :vista";
            $params[":vista"] = [$menusDto->getVista(), \PDO::PARAM_STR];
        }

        if ($menusDto->getRuta() !== null && $menusDto->getRuta() !== "") {
            $where[] = "ruta = :ruta";
            $params[":ruta"] = [$menusDto->getRuta(), \PDO::PARAM_STR];
        }

        if ($menusDto->getIcono() !== null && $menusDto->getIcono() !== "") {
            $where[] = "icono = :icono";
            $params[":icono"] = [$menusDto->getIcono(), \PDO::PARAM_STR];
        }

        if ($menusDto->getOrden() !== null && $menusDto->getOrden() !== "") {
            $where[] = "orden = :orden";
            $params[":orden"] = [$menusDto->getOrden(), \PDO::PARAM_INT];
        }

        if ($menusDto->getEsContenedor() !== null && $menusDto->getEsContenedor() !== "") {
            $where[] = "esContenedor = :esContenedor";
            $params[":esContenedor"] = [$menusDto->getEsContenedor(), \PDO::PARAM_STR];
        }

        if ($menusDto->getActivo() !== null && $menusDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$menusDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($menusDto->getFechaRegistro() !== null && $menusDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$menusDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($menusDto->getFechaModificacion() !== null && $menusDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$menusDto->getFechaModificacion(), \PDO::PARAM_STR];
        }

        if (!empty($opts) && isset($opts["where"]) && is_array($opts["where"])) {
            $buildWhere = DaoHelper::buildWhereDateRange($opts["where"]);

            if (empty($buildWhere["where"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $where  = array_merge($where, $buildWhere["where"]);
            $params = array_merge($params, $buildWhere["params"]);
        }

        $allowedFields = ["idMenu", "idSistema", "idMenuPadre", "titulo", "vista", "ruta", "icono", "orden", "esContenedor", "activo", "fechaRegistro", "fechaModificacion"];
        $buildOrder = ["sql" => ""];

        if (!empty($opts) && isset($opts["order"]) && is_array($opts["order"])) {
            if (empty($opts["order"]["field"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $field = (string) $opts["order"]["field"];

            if (!in_array($field, $allowedFields, true)) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $buildOrder = DaoHelper::buildOrderBy($opts["order"]);
        }

        $buildLimit = ["sql" => ""];

        if (!empty($opts) && isset($opts["pagination"]) && is_array($opts["pagination"])) {
            if (!isset($opts["pagination"]["limit"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $buildLimit = DaoHelper::buildLimitOffset($opts["pagination"]);

            if ($buildLimit["sql"] === "") {
                $this->releaseConnection($isOwned);
                return $tmp;
            }
        }
        
        if ($fields === null) {
            $query = "SELECT idMenu, idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor, activo, fechaRegistro, fechaModificacion FROM menus";
        } else {
            $query = "SELECT " . $fields . " FROM menus";
        }

        if (!empty($where)) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        $query .= $buildOrder["sql"] . $buildLimit["sql"];
        $stmt = $this->cnx->prepare($query);
        
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $data = [];
            if ($fields === null) {
                foreach ($rows as $i => $row) {
                    $r = new MenusDTO();
                    $r->setIdMenu($row["idMenu"]);
                    $r->setIdSistema($row["idSistema"]);
                    $r->setIdMenuPadre($row["idMenuPadre"]);
                    $r->setTitulo($row["titulo"]);
                    $r->setVista($row["vista"]);
                    $r->setRuta($row["ruta"]);
                    $r->setIcono($row["icono"]);
                    $r->setOrden($row["orden"]);
                    $r->setEsContenedor($row["esContenedor"]);
                    $r->setActivo($row["activo"]);
                    $r->setFechaRegistro($row["fechaRegistro"]);
                    $r->setFechaModificacion($row["fechaModificacion"]);
                    $data[$i] = $r;
                }
            } else {
                $data["total"] = $rows[0]["total"];
            }

            if (!empty($data)) {
                $tmp = $data;
            }
        }

        $this->releaseConnection($isOwned);

        return $tmp;
    }

    public function updateMenus($menusDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($menusDto->getIdMenu() !== null && $menusDto->getIdMenu() !== "") {
            $params[":idMenu"] = [$menusDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menusDto->getIdSistema() !== null && $menusDto->getIdSistema() !== "") {
            $set[] = "idSistema = :idSistema";
            $params[":idSistema"] = [$menusDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($menusDto->getIdMenuPadre() !== null && $menusDto->getIdMenuPadre() !== "") {
            $set[] = "idMenuPadre = :idMenuPadre";
            $params[":idMenuPadre"] = [$menusDto->getIdMenuPadre(), \PDO::PARAM_INT];
        }

        if ($menusDto->getTitulo() !== null && $menusDto->getTitulo() !== "") {
            $set[] = "titulo = :titulo";
            $params[":titulo"] = [$menusDto->getTitulo(), \PDO::PARAM_STR];
        }

        if ($menusDto->getVista() !== null && $menusDto->getVista() !== "") {
            $set[] = "vista = :vista";
            $params[":vista"] = [$menusDto->getVista(), \PDO::PARAM_STR];
        }

        if ($menusDto->getRuta() !== null && $menusDto->getRuta() !== "") {
            $set[] = "ruta = :ruta";
            $params[":ruta"] = [$menusDto->getRuta(), \PDO::PARAM_STR];
        }

        if ($menusDto->getIcono() !== null && $menusDto->getIcono() !== "") {
            $set[] = "icono = :icono";
            $params[":icono"] = [$menusDto->getIcono(), \PDO::PARAM_STR];
        }

        if ($menusDto->getOrden() !== null && $menusDto->getOrden() !== "") {
            $set[] = "orden = :orden";
            $params[":orden"] = [$menusDto->getOrden(), \PDO::PARAM_INT];
        }

        if ($menusDto->getEsContenedor() !== null && $menusDto->getEsContenedor() !== "") {
            $set[] = "esContenedor = :esContenedor";
            $params[":esContenedor"] = [$menusDto->getEsContenedor(), \PDO::PARAM_STR];
        }

        if ($menusDto->getActivo() !== null && $menusDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$menusDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $query = "UPDATE menus SET " . implode(", ", $set) . " WHERE idMenu = :idMenu";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenusDTO();
            $tmpDto->setIdMenu((int) $menusDto->getIdMenu());

            $tmp = $this->selectMenus($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
