<?php

namespace app\models\dao\adscripciones;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\adscripciones\AdscripcionesDTO;

class AdscripcionesDAO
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

    public function insertAdscripciones($adscripcionesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($adscripcionesDto->getIdAdscripcionPadre() !== null && $adscripcionesDto->getIdAdscripcionPadre() !== "") {
            $params[":idAdscripcionPadre"] = [$adscripcionesDto->getIdAdscripcionPadre(), \PDO::PARAM_INT];
        } else {
            $params[":idAdscripcionPadre"] = [null, \PDO::PARAM_NULL];
        }

        if ($adscripcionesDto->getCveTipoAdscripcion() !== null && $adscripcionesDto->getCveTipoAdscripcion() !== "") {
            $params[":cveTipoAdscripcion"] = [$adscripcionesDto->getCveTipoAdscripcion(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getNombreAdscripcion() !== null && $adscripcionesDto->getNombreAdscripcion() !== "") {
            $params[":nombreAdscripcion"] = [$adscripcionesDto->getNombreAdscripcion(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getNomenclatura() !== null && $adscripcionesDto->getNomenclatura() !== "") {
            $params[":nomenclatura"] = [$adscripcionesDto->getNomenclatura(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getActivo() !== null && $adscripcionesDto->getActivo() !== "") {
            $params[":activo"] = [$adscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO adscripciones (idAdscripcionPadre, cveTipoAdscripcion, nombreAdscripcion, nomenclatura, activo) VALUES (:idAdscripcionPadre, :cveTipoAdscripcion, :nombreAdscripcion, :nomenclatura, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new AdscripcionesDTO();
            $tmpDto->setIdAdscripcion((int) $this->cnx->lastInsertId());

            $tmp = $this->selectAdscripciones($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectAdscripciones($adscripcionesDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($adscripcionesDto->getIdAdscripcion() !== null && $adscripcionesDto->getIdAdscripcion() !== "") {
            $where[] = "idAdscripcion = :idAdscripcion";
            $params[":idAdscripcion"] = [$adscripcionesDto->getIdAdscripcion(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getIdAdscripcionPadre() !== null && $adscripcionesDto->getIdAdscripcionPadre() !== "") {
            $where[] = "idAdscripcionPadre = :idAdscripcionPadre";
            $params[":idAdscripcionPadre"] = [$adscripcionesDto->getIdAdscripcionPadre(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getCveTipoAdscripcion() !== null && $adscripcionesDto->getCveTipoAdscripcion() !== "") {
            $where[] = "cveTipoAdscripcion = :cveTipoAdscripcion";
            $params[":cveTipoAdscripcion"] = [$adscripcionesDto->getCveTipoAdscripcion(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getNombreAdscripcion() !== null && $adscripcionesDto->getNombreAdscripcion() !== "") {
            $where[] = "nombreAdscripcion = :nombreAdscripcion";
            $params[":nombreAdscripcion"] = [$adscripcionesDto->getNombreAdscripcion(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getNomenclatura() !== null && $adscripcionesDto->getNomenclatura() !== "") {
            $where[] = "nomenclatura = :nomenclatura";
            $params[":nomenclatura"] = [$adscripcionesDto->getNomenclatura(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getActivo() !== null && $adscripcionesDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$adscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getFechaRegistro() !== null && $adscripcionesDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$adscripcionesDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getFechaModificacion() !== null && $adscripcionesDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$adscripcionesDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idAdscripcion", "idAdscripcionPadre", "cveTipoAdscripcion", "nombreAdscripcion", "nomenclatura", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idAdscripcion, idAdscripcionPadre, cveTipoAdscripcion, nombreAdscripcion, nomenclatura, activo, fechaRegistro, fechaModificacion FROM adscripciones";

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
                $r = new AdscripcionesDTO();
                $r->setIdAdscripcion($row["idAdscripcion"]);
                $r->setIdAdscripcionPadre($row["idAdscripcionPadre"]);
                $r->setCveTipoAdscripcion($row["cveTipoAdscripcion"]);
                $r->setNombreAdscripcion($row["nombreAdscripcion"]);
                $r->setNomenclatura($row["nomenclatura"]);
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

    public function updateAdscripciones($adscripcionesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($adscripcionesDto->getIdAdscripcion() !== null && $adscripcionesDto->getIdAdscripcion() !== "") {
            $params[":idAdscripcion"] = [$adscripcionesDto->getIdAdscripcion(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getIdAdscripcionPadre() !== null && $adscripcionesDto->getIdAdscripcionPadre() !== "") {
            $set[] = "idAdscripcionPadre = :idAdscripcionPadre";
            $params[":idAdscripcionPadre"] = [$adscripcionesDto->getIdAdscripcionPadre(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getCveTipoAdscripcion() !== null && $adscripcionesDto->getCveTipoAdscripcion() !== "") {
            $set[] = "cveTipoAdscripcion = :cveTipoAdscripcion";
            $params[":cveTipoAdscripcion"] = [$adscripcionesDto->getCveTipoAdscripcion(), \PDO::PARAM_INT];
        }

        if ($adscripcionesDto->getNombreAdscripcion() !== null && $adscripcionesDto->getNombreAdscripcion() !== "") {
            $set[] = "nombreAdscripcion = :nombreAdscripcion";
            $params[":nombreAdscripcion"] = [$adscripcionesDto->getNombreAdscripcion(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getNomenclatura() !== null && $adscripcionesDto->getNomenclatura() !== "") {
            $set[] = "nomenclatura = :nomenclatura";
            $params[":nomenclatura"] = [$adscripcionesDto->getNomenclatura(), \PDO::PARAM_STR];
        }

        if ($adscripcionesDto->getActivo() !== null && $adscripcionesDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$adscripcionesDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE adscripciones SET " . implode(", ", $set) . " WHERE idAdscripcion = :idAdscripcion";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new AdscripcionesDTO();
            $tmpDto->setIdAdscripcion((int) $adscripcionesDto->getIdAdscripcion());

            $tmp = $this->selectAdscripciones($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
