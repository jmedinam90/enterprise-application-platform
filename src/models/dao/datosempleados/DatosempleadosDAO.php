<?php

namespace app\models\dao\datosempleados;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\datosempleados\DatosempleadosDTO;

class DatosempleadosDAO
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

    public function insertDatosempleados($datosempleadosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($datosempleadosDto->getIdPersona() !== null && $datosempleadosDto->getIdPersona() !== "") {
            $params[":idPersona"] = [$datosempleadosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getIdAdscripcion() !== null && $datosempleadosDto->getIdAdscripcion() !== "") {
            $params[":idAdscripcion"] = [$datosempleadosDto->getIdAdscripcion(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getCveServidorp() !== null && $datosempleadosDto->getCveServidorp() !== "") {
            $params[":cveServidorp"] = [$datosempleadosDto->getCveServidorp(), \PDO::PARAM_STR];
        } else {
            $params[":cveServidorp"] = [null, \PDO::PARAM_NULL];
        }

        if ($datosempleadosDto->getActivo() !== null && $datosempleadosDto->getActivo() !== "") {
            $params[":activo"] = [$datosempleadosDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO datos_empleados (idPersona, idAdscripcion, cveServidorp, activo) VALUES (:idPersona, :idAdscripcion, :cveServidorp, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new DatosempleadosDTO();
            $tmpDto->setIdEmpleado((int) $this->cnx->lastInsertId());

            $tmp = $this->selectDatosempleados($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectDatosempleados($datosempleadosDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($datosempleadosDto->getIdEmpleado() !== null && $datosempleadosDto->getIdEmpleado() !== "") {
            $where[] = "idEmpleado = :idEmpleado";
            $params[":idEmpleado"] = [$datosempleadosDto->getIdEmpleado(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getIdPersona() !== null && $datosempleadosDto->getIdPersona() !== "") {
            $where[] = "idPersona = :idPersona";
            $params[":idPersona"] = [$datosempleadosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getIdAdscripcion() !== null && $datosempleadosDto->getIdAdscripcion() !== "") {
            $where[] = "idAdscripcion = :idAdscripcion";
            $params[":idAdscripcion"] = [$datosempleadosDto->getIdAdscripcion(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getCveServidorp() !== null && $datosempleadosDto->getCveServidorp() !== "") {
            $where[] = "cveServidorp = :cveServidorp";
            $params[":cveServidorp"] = [$datosempleadosDto->getCveServidorp(), \PDO::PARAM_STR];
        }

        if ($datosempleadosDto->getActivo() !== null && $datosempleadosDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$datosempleadosDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($datosempleadosDto->getFechaRegistro() !== null && $datosempleadosDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$datosempleadosDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($datosempleadosDto->getFechaModificacion() !== null && $datosempleadosDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$datosempleadosDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idEmpleado", "idPersona", "idAdscripcion", "cveServidorp", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idEmpleado, idPersona, idAdscripcion, cveServidorp, activo, fechaRegistro, fechaModificacion FROM datos_empleados";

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
                $r = new DatosempleadosDTO();
                $r->setIdEmpleado($row["idEmpleado"]);
                $r->setIdPersona($row["idPersona"]);
                $r->setIdAdscripcion($row["idAdscripcion"]);
                $r->setCveServidorp($row["cveServidorp"]);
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

    public function updateDatosempleados($datosempleadosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($datosempleadosDto->getIdEmpleado() !== null && $datosempleadosDto->getIdEmpleado() !== "") {
            $params[":idEmpleado"] = [$datosempleadosDto->getIdEmpleado(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getIdPersona() !== null && $datosempleadosDto->getIdPersona() !== "") {
            $set[] = "idPersona = :idPersona";
            $params[":idPersona"] = [$datosempleadosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getIdAdscripcion() !== null && $datosempleadosDto->getIdAdscripcion() !== "") {
            $set[] = "idAdscripcion = :idAdscripcion";
            $params[":idAdscripcion"] = [$datosempleadosDto->getIdAdscripcion(), \PDO::PARAM_INT];
        }

        if ($datosempleadosDto->getCveServidorp() !== null && $datosempleadosDto->getCveServidorp() !== "") {
            $set[] = "cveServidorp = :cveServidorp";
            $params[":cveServidorp"] = [$datosempleadosDto->getCveServidorp(), \PDO::PARAM_STR];
        }

        if ($datosempleadosDto->getActivo() !== null && $datosempleadosDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$datosempleadosDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE datos_empleados SET " . implode(", ", $set) . " WHERE idEmpleado = :idEmpleado";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new DatosempleadosDTO();
            $tmpDto->setIdEmpleado((int) $datosempleadosDto->getIdEmpleado());

            $tmp = $this->selectDatosempleados($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
