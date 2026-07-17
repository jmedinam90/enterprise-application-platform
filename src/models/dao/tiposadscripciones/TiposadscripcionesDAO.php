<?php

namespace app\models\dao\tiposadscripciones;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\tiposadscripciones\TiposadscripcionesDTO;

class TiposadscripcionesDAO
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

    public function insertTiposadscripciones($tiposadscripcionesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($tiposadscripcionesDto->getDesTipoAdscripcion() !== null && $tiposadscripcionesDto->getDesTipoAdscripcion() !== "") {
            $params[":desTipoAdscripcion"] = [$tiposadscripcionesDto->getDesTipoAdscripcion(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getActivo() !== null && $tiposadscripcionesDto->getActivo() !== "") {
            $params[":activo"] = [$tiposadscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO tipos_adscripciones (desTipoAdscripcion, activo) VALUES (:desTipoAdscripcion, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new TiposadscripcionesDTO();
            $tmpDto->setCveTipoAdscripcion((int) $this->cnx->lastInsertId());

            $tmp = $this->selectTiposadscripciones($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectTiposadscripciones($tiposadscripcionesDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($tiposadscripcionesDto->getCveTipoAdscripcion() !== null && $tiposadscripcionesDto->getCveTipoAdscripcion() !== "") {
            $where[] = "cveTipoAdscripcion = :cveTipoAdscripcion";
            $params[":cveTipoAdscripcion"] = [$tiposadscripcionesDto->getCveTipoAdscripcion(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getDesTipoAdscripcion() !== null && $tiposadscripcionesDto->getDesTipoAdscripcion() !== "") {
            $where[] = "desTipoAdscripcion = :desTipoAdscripcion";
            $params[":desTipoAdscripcion"] = [$tiposadscripcionesDto->getDesTipoAdscripcion(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getActivo() !== null && $tiposadscripcionesDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$tiposadscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getFechaRegistro() !== null && $tiposadscripcionesDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$tiposadscripcionesDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getFechaModificacion() !== null && $tiposadscripcionesDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$tiposadscripcionesDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["cveTipoAdscripcion", "desTipoAdscripcion", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT cveTipoAdscripcion, desTipoAdscripcion, activo, fechaRegistro, fechaModificacion FROM tipos_adscripciones";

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
                $r = new TiposadscripcionesDTO();
                $r->setCveTipoAdscripcion($row["cveTipoAdscripcion"]);
                $r->setDesTipoAdscripcion($row["desTipoAdscripcion"]);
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

    public function updateTiposadscripciones($tiposadscripcionesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($tiposadscripcionesDto->getCveTipoAdscripcion() !== null && $tiposadscripcionesDto->getCveTipoAdscripcion() !== "") {
            $params[":cveTipoAdscripcion"] = [$tiposadscripcionesDto->getCveTipoAdscripcion(), \PDO::PARAM_INT];
        }

        if ($tiposadscripcionesDto->getDesTipoAdscripcion() !== null && $tiposadscripcionesDto->getDesTipoAdscripcion() !== "") {
            $set[] = "desTipoAdscripcion = :desTipoAdscripcion";
            $params[":desTipoAdscripcion"] = [$tiposadscripcionesDto->getDesTipoAdscripcion(), \PDO::PARAM_STR];
        }

        if ($tiposadscripcionesDto->getActivo() !== null && $tiposadscripcionesDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$tiposadscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $query = "UPDATE tipos_adscripciones SET " . implode(", ", $set) . " WHERE cveTipoAdscripcion = :cveTipoAdscripcion";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new TiposadscripcionesDTO();
            $tmpDto->setCveTipoAdscripcion((int) $tiposadscripcionesDto->getCveTipoAdscripcion());

            $tmp = $this->selectTiposadscripciones($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
