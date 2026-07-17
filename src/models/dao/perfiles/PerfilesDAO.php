<?php

namespace app\models\dao\perfiles;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\helpers\SessionHelper;
use app\models\dto\perfiles\PerfilesDTO;

class PerfilesDAO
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

    public function insertPerfiles($perfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($perfilesDto->getIdSistema() !== null && $perfilesDto->getIdSistema() !== "") {
            $params[":idSistema"] = [$perfilesDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($perfilesDto->getNombrePerfil() !== null && $perfilesDto->getNombrePerfil() !== "") {
            $params[":nombrePerfil"] = [$perfilesDto->getNombrePerfil(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getDescripcion() !== null && $perfilesDto->getDescripcion() !== "") {
            $params[":descripcion"] = [$perfilesDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getActivo() !== null && $perfilesDto->getActivo() !== "") {
            $params[":activo"] = [$perfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO perfiles (idSistema, nombrePerfil, descripcion, activo) VALUES (:idSistema, :nombrePerfil, :descripcion, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PerfilesDTO();
            $tmpDto->setIdPerfil((int) $this->cnx->lastInsertId());

            $tmp = $this->selectPerfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectPerfiles($perfilesDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($perfilesDto->getIdPerfil() !== null && $perfilesDto->getIdPerfil() !== "") {
            $where[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$perfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($perfilesDto->getIdSistema() !== null && $perfilesDto->getIdSistema() !== "") {
            $where[] = "idSistema = :idSistema";
            $params[":idSistema"] = [$perfilesDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($perfilesDto->getNombrePerfil() !== null && $perfilesDto->getNombrePerfil() !== "") {
            $where[] = "nombrePerfil = :nombrePerfil";
            $params[":nombrePerfil"] = [$perfilesDto->getNombrePerfil(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getDescripcion() !== null && $perfilesDto->getDescripcion() !== "") {
            $where[] = "descripcion = :descripcion";
            $params[":descripcion"] = [$perfilesDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getActivo() !== null && $perfilesDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$perfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getFechaRegistro() !== null && $perfilesDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$perfilesDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getFechaModificacion() !== null && $perfilesDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$perfilesDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idPerfil", "idSistema", "nombrePerfil", "descripcion", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idPerfil, idSistema, nombrePerfil, descripcion, activo, fechaRegistro, fechaModificacion FROM perfiles";

        SessionHelper::isLogged();

        $esRoot = isset($_SESSION['user']['perfiles'])
            && in_array('ROOT', array_column($_SESSION['user']['perfiles'], 'nombrePerfil'));

        if (!$esRoot &&  (int) $perfilesDto->getIdSistema() === 1) {
            $where[] = "idPerfil <> 1";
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
            foreach ($rows as $i => $row) {
                $r = new PerfilesDTO();
                $r->setIdPerfil($row["idPerfil"]);
                $r->setIdSistema($row["idSistema"]);
                $r->setNombrePerfil($row["nombrePerfil"]);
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

    public function updatePerfiles($perfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($perfilesDto->getIdPerfil() !== null && $perfilesDto->getIdPerfil() !== "") {
            $params[":idPerfil"] = [$perfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($perfilesDto->getIdSistema() !== null && $perfilesDto->getIdSistema() !== "") {
            $set[] = "idSistema = :idSistema";
            $params[":idSistema"] = [$perfilesDto->getIdSistema(), \PDO::PARAM_INT];
        }

        if ($perfilesDto->getNombrePerfil() !== null && $perfilesDto->getNombrePerfil() !== "") {
            $set[] = "nombrePerfil = :nombrePerfil";
            $params[":nombrePerfil"] = [$perfilesDto->getNombrePerfil(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getDescripcion() !== null && $perfilesDto->getDescripcion() !== "") {
            $set[] = "descripcion = :descripcion";
            $params[":descripcion"] = [$perfilesDto->getDescripcion(), \PDO::PARAM_STR];
        }

        if ($perfilesDto->getActivo() !== null && $perfilesDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$perfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE perfiles SET " . implode(", ", $set) . " WHERE idPerfil = :idPerfil";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PerfilesDTO();
            $tmpDto->setIdPerfil((int) $perfilesDto->getIdPerfil());

            $tmp = $this->selectPerfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
