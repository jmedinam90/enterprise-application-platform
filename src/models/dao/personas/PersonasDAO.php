<?php

namespace app\models\dao\personas;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\personas\PersonasDTO;

class PersonasDAO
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

    public function insertPersonas($personasDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($personasDto->getNombre() !== null && $personasDto->getNombre() !== "") {
            $params[":nombre"] = [$personasDto->getNombre(), \PDO::PARAM_STR];
        }

        if ($personasDto->getPaterno() !== null && $personasDto->getPaterno() !== "") {
            $params[":paterno"] = [$personasDto->getPaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getMaterno() !== null && $personasDto->getMaterno() !== "") {
            $params[":materno"] = [$personasDto->getMaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getCurp() !== null && $personasDto->getCurp() !== "") {
            $params[":curp"] = [$personasDto->getCurp(), \PDO::PARAM_STR];
        } else {
            $params[":curp"] = [null, \PDO::PARAM_NULL];
        }

        if ($personasDto->getRfc() !== null && $personasDto->getRfc() !== "") {
            $params[":rfc"] = [$personasDto->getRfc(), \PDO::PARAM_STR];
        } else {
            $params[":rfc"] = [null, \PDO::PARAM_NULL];
        }

        if ($personasDto->getSexo() !== null && $personasDto->getSexo() !== "") {
            $params[":sexo"] = [$personasDto->getSexo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getFechaNacimiento() !== null && $personasDto->getFechaNacimiento() !== "") {
            $params[":fechaNacimiento"] = [$personasDto->getFechaNacimiento(), \PDO::PARAM_STR];
        } else {
            $params[":fechaNacimiento"] = [null, \PDO::PARAM_NULL];;    
        }

        if ($personasDto->getCorreo() !== null && $personasDto->getCorreo() !== "") {
            $params[":correo"] = [$personasDto->getCorreo(), \PDO::PARAM_STR];
        } else {
            $params[":correo"] = [null, \PDO::PARAM_NULL];
        }

        if ($personasDto->getTelefono() !== null && $personasDto->getTelefono() !== "") {
            $params[":telefono"] = [$personasDto->getTelefono(), \PDO::PARAM_STR];
        } else {
            $params[":telefono"] = [null, \PDO::PARAM_NULL];
        }

        if ($personasDto->getOrigenSistemas() !== null && $personasDto->getOrigenSistemas() !== "") {
            $params[":origenSistemas"] = [$personasDto->getOrigenSistemas(), \PDO::PARAM_STR];
        }

        if ($personasDto->getActivo() !== null && $personasDto->getActivo() !== "") {
            $params[":activo"] = [$personasDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO personas (nombre, paterno, materno, curp, rfc, sexo, fechaNacimiento, correo, telefono, origenSistemas, activo) VALUES (:nombre, :paterno, :materno, :curp, :rfc, :sexo, :fechaNacimiento, :correo, :telefono, :origenSistemas, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PersonasDTO();
            $tmpDto->setIdPersona((int) $this->cnx->lastInsertId());

            $tmp = $this->selectPersonas($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectPersonas($personasDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($personasDto->getIdPersona() !== null && $personasDto->getIdPersona() !== "") {
            $where[] = "idPersona = :idPersona";
            $params[":idPersona"] = [$personasDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($personasDto->getNombre() !== null && $personasDto->getNombre() !== "") {
            $where[] = "nombre = :nombre";
            $params[":nombre"] = [$personasDto->getNombre(), \PDO::PARAM_STR];
        }

        if ($personasDto->getPaterno() !== null && $personasDto->getPaterno() !== "") {
            $where[] = "paterno = :paterno";
            $params[":paterno"] = [$personasDto->getPaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getMaterno() !== null && $personasDto->getMaterno() !== "") {
            $where[] = "materno = :materno";
            $params[":materno"] = [$personasDto->getMaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getCurp() !== null && $personasDto->getCurp() !== "") {
            $where[] = "curp = :curp";
            $params[":curp"] = [$personasDto->getCurp(), \PDO::PARAM_STR];
        }

        if ($personasDto->getRfc() !== null && $personasDto->getRfc() !== "") {
            $where[] = "rfc = :rfc";
            $params[":rfc"] = [$personasDto->getRfc(), \PDO::PARAM_STR];
        }

        if ($personasDto->getSexo() !== null && $personasDto->getSexo() !== "") {
            $where[] = "sexo = :sexo";
            $params[":sexo"] = [$personasDto->getSexo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getFechaNacimiento() !== null && $personasDto->getFechaNacimiento() !== "") {
            $where[] = "fechaNacimiento = :fechaNacimiento";
            $params[":fechaNacimiento"] = [$personasDto->getFechaNacimiento(), \PDO::PARAM_STR];
        }

        if ($personasDto->getCorreo() !== null && $personasDto->getCorreo() !== "") {
            $where[] = "correo = :correo";
            $params[":correo"] = [$personasDto->getCorreo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getTelefono() !== null && $personasDto->getTelefono() !== "") {
            $where[] = "telefono = :telefono";
            $params[":telefono"] = [$personasDto->getTelefono(), \PDO::PARAM_STR];
        }

        if ($personasDto->getOrigenSistemas() !== null && $personasDto->getOrigenSistemas() !== "") {
            $where[] = "origenSistemas = :origenSistemas";
            $params[":origenSistemas"] = [$personasDto->getOrigenSistemas(), \PDO::PARAM_STR];
        }

        if ($personasDto->getActivo() !== null && $personasDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$personasDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getFechaRegistro() !== null && $personasDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$personasDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($personasDto->getFechaModificacion() !== null && $personasDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$personasDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idPersona", "nombre", "paterno", "materno", "curp", "rfc", "sexo", "fechaNacimiento", "correo", "telefono", "origenSistemas", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idPersona, nombre, paterno, materno, curp, rfc, sexo, fechaNacimiento, correo, telefono, origenSistemas, activo, fechaRegistro, fechaModificacion FROM personas";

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
                $r = new PersonasDTO();
                $r->setIdPersona($row["idPersona"]);
                $r->setNombre($row["nombre"]);
                $r->setPaterno($row["paterno"]);
                $r->setMaterno($row["materno"]);
                $r->setCurp($row["curp"]);
                $r->setRfc($row["rfc"]);
                $r->setSexo($row["sexo"]);
                $r->setFechaNacimiento($row["fechaNacimiento"]);
                $r->setCorreo($row["correo"]);
                $r->setTelefono($row["telefono"]);
                $r->setOrigenSistemas($row["origenSistemas"]);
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

    public function updatePersonas($personasDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($personasDto->getIdPersona() !== null && $personasDto->getIdPersona() !== "") {
            $params[":idPersona"] = [$personasDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($personasDto->getNombre() !== null && $personasDto->getNombre() !== "") {
            $set[] = "nombre = :nombre";
            $params[":nombre"] = [$personasDto->getNombre(), \PDO::PARAM_STR];
        }

        if ($personasDto->getPaterno() !== null && $personasDto->getPaterno() !== "") {
            $set[] = "paterno = :paterno";
            $params[":paterno"] = [$personasDto->getPaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getMaterno() !== null && $personasDto->getMaterno() !== "") {
            $set[] = "materno = :materno";
            $params[":materno"] = [$personasDto->getMaterno(), \PDO::PARAM_STR];
        }

        if ($personasDto->getCurp() !== null && $personasDto->getCurp() !== "") {
            $set[] = "curp = :curp";
            $params[":curp"] = [$personasDto->getCurp(), \PDO::PARAM_STR];
        }

        if ($personasDto->getRfc() !== null && $personasDto->getRfc() !== "") {
            $set[] = "rfc = :rfc";
            $params[":rfc"] = [$personasDto->getRfc(), \PDO::PARAM_STR];
        }

        if ($personasDto->getSexo() !== null && $personasDto->getSexo() !== "") {
            $set[] = "sexo = :sexo";
            $params[":sexo"] = [$personasDto->getSexo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getFechaNacimiento() !== null && $personasDto->getFechaNacimiento() !== "") {
            $set[] = "fechaNacimiento = :fechaNacimiento";
            $params[":fechaNacimiento"] = [$personasDto->getFechaNacimiento(), \PDO::PARAM_STR];
        }

        if ($personasDto->getCorreo() !== null && $personasDto->getCorreo() !== "") {
            $set[] = "correo = :correo";
            $params[":correo"] = [$personasDto->getCorreo(), \PDO::PARAM_STR];
        }

        if ($personasDto->getTelefono() !== null && $personasDto->getTelefono() !== "") {
            $set[] = "telefono = :telefono";
            $params[":telefono"] = [$personasDto->getTelefono(), \PDO::PARAM_STR];
        }

        if ($personasDto->getOrigenSistemas() !== null && $personasDto->getOrigenSistemas() !== "") {
            $set[] = "origenSistemas = :origenSistemas";
            $params[":origenSistemas"] = [$personasDto->getOrigenSistemas(), \PDO::PARAM_STR];
        }

        if ($personasDto->getActivo() !== null && $personasDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$personasDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE personas SET " . implode(", ", $set) . " WHERE idPersona = :idPersona";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new PersonasDTO();
            $tmpDto->setIdPersona((int) $personasDto->getIdPersona());

            $tmp = $this->selectPersonas($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
