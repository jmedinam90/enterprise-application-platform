<?php

namespace app\models\dao\permisos;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\permisos\PermisosDTO;

class PermisosDAO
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

    public function insertPermisos($permisosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($permisosDto->getInsertar() !== null && $permisosDto->getInsertar() !== "") {
            $params[":insertar"] = [$permisosDto->getInsertar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getConsultar() !== null && $permisosDto->getConsultar() !== "") {
            $params[":consultar"] = [$permisosDto->getConsultar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActualizar() !== null && $permisosDto->getActualizar() !== "") {
            $params[":actualizar"] = [$permisosDto->getActualizar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getEliminar() !== null && $permisosDto->getEliminar() !== "") {
            $params[":eliminar"] = [$permisosDto->getEliminar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActivo() !== null && $permisosDto->getActivo() !== "") {
            $params[":activo"] = [$permisosDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES (:insertar, :consultar, :actualizar, :eliminar, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PermisosDTO();
            $tmpDto->setCvePermiso((int) $this->cnx->lastInsertId());

            $tmp = $this->selectPermisos($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectPermisos($permisosDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($permisosDto->getCvePermiso() !== null && $permisosDto->getCvePermiso() !== "") {
            $where[] = "cvePermiso = :cvePermiso";
            $params[":cvePermiso"] = [$permisosDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($permisosDto->getInsertar() !== null && $permisosDto->getInsertar() !== "") {
            $where[] = "insertar = :insertar";
            $params[":insertar"] = [$permisosDto->getInsertar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getConsultar() !== null && $permisosDto->getConsultar() !== "") {
            $where[] = "consultar = :consultar";
            $params[":consultar"] = [$permisosDto->getConsultar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActualizar() !== null && $permisosDto->getActualizar() !== "") {
            $where[] = "actualizar = :actualizar";
            $params[":actualizar"] = [$permisosDto->getActualizar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getEliminar() !== null && $permisosDto->getEliminar() !== "") {
            $where[] = "eliminar = :eliminar";
            $params[":eliminar"] = [$permisosDto->getEliminar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActivo() !== null && $permisosDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$permisosDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getFechaRegistro() !== null && $permisosDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$permisosDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getFechaModificacion() !== null && $permisosDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$permisosDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["cvePermiso", "insertar", "consultar", "actualizar", "eliminar", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT cvePermiso, insertar, consultar, actualizar, eliminar, activo, fechaRegistro, fechaModificacion FROM permisos";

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
                $r = new PermisosDTO();
                $r->setCvePermiso($row["cvePermiso"]);
                $r->setInsertar($row["insertar"]);
                $r->setConsultar($row["consultar"]);
                $r->setActualizar($row["actualizar"]);
                $r->setEliminar($row["eliminar"]);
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

    public function updatePermisos($permisosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($permisosDto->getCvePermiso() !== null && $permisosDto->getCvePermiso() !== "") {
            $params[":cvePermiso"] = [$permisosDto->getCvePermiso(), \PDO::PARAM_INT];
        }

        if ($permisosDto->getInsertar() !== null && $permisosDto->getInsertar() !== "") {
            $set[] = "insertar = :insertar";
            $params[":insertar"] = [$permisosDto->getInsertar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getConsultar() !== null && $permisosDto->getConsultar() !== "") {
            $set[] = "consultar = :consultar";
            $params[":consultar"] = [$permisosDto->getConsultar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActualizar() !== null && $permisosDto->getActualizar() !== "") {
            $set[] = "actualizar = :actualizar";
            $params[":actualizar"] = [$permisosDto->getActualizar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getEliminar() !== null && $permisosDto->getEliminar() !== "") {
            $set[] = "eliminar = :eliminar";
            $params[":eliminar"] = [$permisosDto->getEliminar(), \PDO::PARAM_STR];
        }

        if ($permisosDto->getActivo() !== null && $permisosDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$permisosDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE permisos SET " . implode(", ", $set) . " WHERE cvePermiso = :cvePermiso";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PermisosDTO();
            $tmpDto->setCvePermiso((int) $permisosDto->getCvePermiso());

            $tmp = $this->selectPermisos($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
