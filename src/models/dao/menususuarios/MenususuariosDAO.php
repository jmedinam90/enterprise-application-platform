<?php

namespace app\models\dao\menususuarios;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\menususuarios\MenususuariosDTO;

class MenususuariosDAO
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

    public function insertMenususuarios($menususuariosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($menususuariosDto->getIdUsuario() !== null && $menususuariosDto->getIdUsuario() !== "") {
            $params[":idUsuario"] = [$menususuariosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdPerfil() !== null && $menususuariosDto->getIdPerfil() !== "") {
            $params[":idPerfil"] = [$menususuariosDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdMenu() !== null && $menususuariosDto->getIdMenu() !== "") {
            $params[":idMenu"] = [$menususuariosDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getCvePermiso() !== null && $menususuariosDto->getCvePermiso() !== "") {
            $params[":cvePermiso"] = [$menususuariosDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getPermitido() !== null && $menususuariosDto->getPermitido() !== "") {
            $params[":permitido"] = [$menususuariosDto->getPermitido(), \PDO::PARAM_STR];
        }

        if ($menususuariosDto->getActivo() !== null && $menususuariosDto->getActivo() !== "") {
            $params[":activo"] = [$menususuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO menus_usuarios (idUsuario, idPerfil, idMenu, cvePermiso, permitido, activo) VALUES (:idUsuario, :idPerfil, :idMenu, :cvePermiso, :permitido, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenususuariosDTO();
            $tmpDto->setIdMenuUsuario((int) $this->cnx->lastInsertId());

            $tmp = $this->selectMenususuarios($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectMenususuarios($menususuariosDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($menususuariosDto->getIdMenuUsuario() !== null && $menususuariosDto->getIdMenuUsuario() !== "") {
            $where[] = "idMenuUsuario = :idMenuUsuario";
            $params[":idMenuUsuario"] = [$menususuariosDto->getIdMenuUsuario(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdUsuario() !== null && $menususuariosDto->getIdUsuario() !== "") {
            $where[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$menususuariosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdPerfil() !== null && $menususuariosDto->getIdPerfil() !== "") {
            $where[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$menususuariosDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdMenu() !== null && $menususuariosDto->getIdMenu() !== "") {
            $where[] = "idMenu = :idMenu";
            $params[":idMenu"] = [$menususuariosDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getCvePermiso() !== null && $menususuariosDto->getCvePermiso() !== "") {
            $where[] = "cvePermiso = :cvePermiso";
            $params[":cvePermiso"] = [$menususuariosDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getPermitido() !== null && $menususuariosDto->getPermitido() !== "") {
            $where[] = "permitido = :permitido";
            $params[":permitido"] = [$menususuariosDto->getPermitido(), \PDO::PARAM_STR];
        }

        if ($menususuariosDto->getActivo() !== null && $menususuariosDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$menususuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($menususuariosDto->getFechaRegistro() !== null && $menususuariosDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$menususuariosDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($menususuariosDto->getFechaModificacion() !== null && $menususuariosDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$menususuariosDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idMenuUsuario", "idUsuario", "idMenu", "idPerfil", "cvePermiso", "permitido", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idMenuUsuario, idUsuario, idPerfil, idMenu, cvePermiso, permitido, activo, fechaRegistro, fechaModificacion FROM menus_usuarios";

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
                $r = new MenususuariosDTO();
                $r->setIdMenuUsuario($row["idMenuUsuario"]);
                $r->setIdUsuario($row["idUsuario"]);
                $r->setIdPerfil($row["idPerfil"]);
                $r->setIdMenu($row["idMenu"]);
                $r->setCvePermiso($row["cvePermiso"]);
                $r->setPermitido($row["permitido"]);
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

    public function updateMenususuarios($menususuariosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($menususuariosDto->getIdMenuUsuario() !== null && $menususuariosDto->getIdMenuUsuario() !== "") {
            $params[":idMenuUsuario"] = [$menususuariosDto->getIdMenuUsuario(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdUsuario() !== null && $menususuariosDto->getIdUsuario() !== "") {
            $set[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$menususuariosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdPerfil() !== null && $menususuariosDto->getIdPerfil() !== "") {
            $set[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$menususuariosDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getIdMenu() !== null && $menususuariosDto->getIdMenu() !== "") {
            $set[] = "idMenu = :idMenu";
            $params[":idMenu"] = [$menususuariosDto->getIdMenu(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getCvePermiso() !== null && $menususuariosDto->getCvePermiso() !== "") {
            $set[] = "cvePermiso = :cvePermiso";
            $params[":cvePermiso"] = [$menususuariosDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($menususuariosDto->getPermitido() !== null && $menususuariosDto->getPermitido() !== "") {
            $set[] = "permitido = :permitido";
            $params[":permitido"] = [$menususuariosDto->getPermitido(), \PDO::PARAM_STR];
        }

        if ($menususuariosDto->getActivo() !== null && $menususuariosDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$menususuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE menus_usuarios SET " . implode(", ", $set) . " WHERE idMenuUsuario = :idMenuUsuario";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new MenususuariosDTO();
            $tmpDto->setIdMenuUsuario((int) $menususuariosDto->getIdMenuUsuario());

            $tmp = $this->selectMenususuarios($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
