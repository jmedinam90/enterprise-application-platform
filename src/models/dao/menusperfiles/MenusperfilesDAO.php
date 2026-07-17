<?php

namespace app\models\dao\menusperfiles;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\menusperfiles\MenusperfilesDTO;

class MenusperfilesDAO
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

    public function insertMenusperfiles($menusperfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($menusperfilesDto->getIdPerfil() !== null && $menusperfilesDto->getIdPerfil() !== "") {
            $params[":idPerfil"] = [$menusperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getIdMenu() !== null && $menusperfilesDto->getIdMenu() !== "") {
            $params[":idMenu"] = [$menusperfilesDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getCvePermiso() !== null && $menusperfilesDto->getCvePermiso() !== "") {
            $params[":cvePermiso"] = [$menusperfilesDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getActivo() !== null && $menusperfilesDto->getActivo() !== "") {
            $params[":activo"] = [$menusperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (:idPerfil, :idMenu, :cvePermiso, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenusperfilesDTO();
            $tmpDto->setIdMenuPerfil((int) $this->cnx->lastInsertId());

            $tmp = $this->selectMenusperfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectMenusperfiles($menusperfilesDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($menusperfilesDto->getIdMenuPerfil() !== null && $menusperfilesDto->getIdMenuPerfil() !== "") {
            $where[] = "idMenuPerfil = :idMenuPerfil";
            $params[":idMenuPerfil"] = [$menusperfilesDto->getIdMenuPerfil(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getIdPerfil() !== null && $menusperfilesDto->getIdPerfil() !== "") {
            $where[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$menusperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getIdMenu() !== null && $menusperfilesDto->getIdMenu() !== "") {
            $where[] = "idMenu = :idMenu";
            $params[":idMenu"] = [$menusperfilesDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getCvePermiso() !== null && $menusperfilesDto->getCvePermiso() !== "") {
            $where[] = "cvePermiso = :cvePermiso";
            $params[":cvePermiso"] = [$menusperfilesDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getActivo() !== null && $menusperfilesDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$menusperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($menusperfilesDto->getFechaRegistro() !== null && $menusperfilesDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$menusperfilesDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($menusperfilesDto->getFechaModificacion() !== null && $menusperfilesDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$menusperfilesDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idMenuPerfil", "idPerfil", "idMenu", "cvePermiso", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idMenuPerfil, idPerfil, idMenu, cvePermiso, activo, fechaRegistro, fechaModificacion FROM menus_perfiles";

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
            foreach ($rows as $i => $row) {
                $r = new MenusperfilesDTO();
                $r->setIdMenuPerfil($row["idMenuPerfil"]);
                $r->setIdPerfil($row["idPerfil"]);
                $r->setIdMenu($row["idMenu"]);
                $r->setCvePermiso($row["cvePermiso"]);
                $r->setActivo($row["activo"]);
                $r->setFechaRegistro($row["fechaRegistro"]);
                $r->setFechaModificacion($row["fechaModificacion"]);
                $data[$i] = $r;
            }

            if (!empty($data)) {
                $tmp = $data;
            }
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function updateMenusperfiles($menusperfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($menusperfilesDto->getIdMenuPerfil() !== null && $menusperfilesDto->getIdMenuPerfil() !== "") {
            $params[":idMenuPerfil"] = [$menusperfilesDto->getIdMenuPerfil(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getIdPerfil() !== null && $menusperfilesDto->getIdPerfil() !== "") {
            $set[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$menusperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getIdMenu() !== null && $menusperfilesDto->getIdMenu() !== "") {
            $set[] = "idMenu = :idMenu";
            $params[":idMenu"] = [$menusperfilesDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getCvePermiso() !== null && $menusperfilesDto->getCvePermiso() !== "") {
            $set[] = "cvePermiso = :cvePermiso";
            $params[":cvePermiso"] = [$menusperfilesDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menusperfilesDto->getActivo() !== null && $menusperfilesDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$menusperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE menus_perfiles SET " . implode(", ", $set) . " WHERE idMenuPerfil = :idMenuPerfil";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenusperfilesDTO();
            $tmpDto->setIdMenuPerfil((int) $menusperfilesDto->getIdMenuPerfil());

            $tmp = $this->selectMenusperfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
