<?php

namespace app\models\dao\sistemas;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\sistemas\SistemasDTO;

class SistemasDAO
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

    public function insertSistemas($sistemasDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($sistemasDto->getClaveSistema() !== null && $sistemasDto->getClaveSistema() !== "") {
            $params[":claveSistema"] = [$sistemasDto->getClaveSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getNombreSistema() !== null && $sistemasDto->getNombreSistema() !== "") {
            $params[":nombreSistema"] = [$sistemasDto->getNombreSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getDescripcion() !== null && $sistemasDto->getDescripcion() !== "") {
            $params[":descripcion"] = [$sistemasDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getActivo() !== null && $sistemasDto->getActivo() !== "") {
            $params[":activo"] = [$sistemasDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO sistemas (claveSistema, nombreSistema, descripcion, activo) VALUES (:claveSistema, :nombreSistema, :descripcion, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new SistemasDTO();
            $tmpDto->setIdSistema((int) $this->cnx->lastInsertId());

            $tmp = $this->selectSistemas($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectSistemas($sistemasDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($sistemasDto->getIdSistema() !== null && $sistemasDto->getIdSistema() !== "") {
            $where[] = "idSistema = :idSistema";
            $params[":idSistema"] = [$sistemasDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($sistemasDto->getClaveSistema() !== null && $sistemasDto->getClaveSistema() !== "") {
            $where[] = "claveSistema = :claveSistema";
            $params[":claveSistema"] = [$sistemasDto->getClaveSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getNombreSistema() !== null && $sistemasDto->getNombreSistema() !== "") {
            $where[] = "nombreSistema = :nombreSistema";
            $params[":nombreSistema"] = [$sistemasDto->getNombreSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getDescripcion() !== null && $sistemasDto->getDescripcion() !== "") {
            $where[] = "descripcion = :descripcion";
            $params[":descripcion"] = [$sistemasDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getActivo() !== null && $sistemasDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$sistemasDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getFechaRegistro() !== null && $sistemasDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$sistemasDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getFechaModificacion() !== null && $sistemasDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$sistemasDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idSistema", "claveSistema", "nombreSistema", "descripcion", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idSistema, claveSistema, nombreSistema, descripcion, activo, fechaRegistro, fechaModificacion FROM sistemas";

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
                $r = new SistemasDTO();
                $r->setIdSistema($row["idSistema"]);
                $r->setClaveSistema($row["claveSistema"]);
                $r->setNombreSistema($row["nombreSistema"]);
                $r->setDescripcion($row["descripcion"]);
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

    public function updateSistemas($sistemasDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($sistemasDto->getIdSistema() !== null && $sistemasDto->getIdSistema() !== "") {
            $params[":idSistema"] = [$sistemasDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($sistemasDto->getClaveSistema() !== null && $sistemasDto->getClaveSistema() !== "") {
            $set[] = "claveSistema = :claveSistema";
            $params[":claveSistema"] = [$sistemasDto->getClaveSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getNombreSistema() !== null && $sistemasDto->getNombreSistema() !== "") {
            $set[] = "nombreSistema = :nombreSistema";
            $params[":nombreSistema"] = [$sistemasDto->getNombreSistema(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getDescripcion() !== null && $sistemasDto->getDescripcion() !== "") {
            $set[] = "descripcion = :descripcion";
            $params[":descripcion"] = [$sistemasDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($sistemasDto->getActivo() !== null && $sistemasDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$sistemasDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $query = "UPDATE sistemas SET " . implode(", ", $set) . " WHERE idSistema = :idSistema";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new SistemasDTO();
            $tmpDto->setIdSistema((int) $sistemasDto->getIdSistema());

            $tmp = $this->selectSistemas($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
