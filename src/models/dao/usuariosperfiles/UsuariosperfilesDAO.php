<?php

namespace app\models\dao\usuariosperfiles;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\usuariosperfiles\UsuariosperfilesDTO;

class UsuariosperfilesDAO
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

    public function insertUsuariosperfiles($usuariosperfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($usuariosperfilesDto->getIdUsuario() !== null && $usuariosperfilesDto->getIdUsuario() !== "") {
            $params[":idUsuario"] = [$usuariosperfilesDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getIdPerfil() !== null && $usuariosperfilesDto->getIdPerfil() !== "") {
            $params[":idPerfil"] = [$usuariosperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getActivo() !== null && $usuariosperfilesDto->getActivo() !== "") {
            $params[":activo"] = [$usuariosperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO usuarios_perfiles (idUsuario, idPerfil, activo) VALUES (:idUsuario, :idPerfil, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new UsuariosperfilesDTO();
            $tmpDto->setIdUsuarioPerfil((int) $this->cnx->lastInsertId());

            $tmp = $this->selectUsuariosperfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectUsuariosperfiles($usuariosperfilesDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($usuariosperfilesDto->getIdUsuarioPerfil() !== null && $usuariosperfilesDto->getIdUsuarioPerfil() !== "") {
            $where[] = "idUsuarioPerfil = :idUsuarioPerfil";
            $params[":idUsuarioPerfil"] = [$usuariosperfilesDto->getIdUsuarioPerfil(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getIdUsuario() !== null && $usuariosperfilesDto->getIdUsuario() !== "") {
            $where[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$usuariosperfilesDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getIdPerfil() !== null && $usuariosperfilesDto->getIdPerfil() !== "") {
            $where[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$usuariosperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getActivo() !== null && $usuariosperfilesDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$usuariosperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($usuariosperfilesDto->getFechaRegistro() !== null && $usuariosperfilesDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$usuariosperfilesDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($usuariosperfilesDto->getFechaModificacion() !== null && $usuariosperfilesDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$usuariosperfilesDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idUsuarioPerfil", "idUsuario", "idPerfil", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idUsuarioPerfil, idUsuario, idPerfil, activo, fechaRegistro, fechaModificacion FROM usuarios_perfiles";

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
                $r = new UsuariosperfilesDTO();
                $r->setIdUsuarioPerfil($row["idUsuarioPerfil"]);
                $r->setIdUsuario($row["idUsuario"]);
                $r->setIdPerfil($row["idPerfil"]);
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

    public function updateUsuariosperfiles($usuariosperfilesDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($usuariosperfilesDto->getIdUsuarioPerfil() !== null && $usuariosperfilesDto->getIdUsuarioPerfil() !== "") {
            $params[":idUsuarioPerfil"] = [$usuariosperfilesDto->getIdUsuarioPerfil(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getIdUsuario() !== null && $usuariosperfilesDto->getIdUsuario() !== "") {
            $set[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$usuariosperfilesDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getIdPerfil() !== null && $usuariosperfilesDto->getIdPerfil() !== "") {
            $set[] = "idPerfil = :idPerfil";
            $params[":idPerfil"] = [$usuariosperfilesDto->getIdPerfil(), \PDO::PARAM_INT];
        }

        if ($usuariosperfilesDto->getActivo() !== null && $usuariosperfilesDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$usuariosperfilesDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $query = "UPDATE usuarios_perfiles SET " . implode(", ", $set) . " WHERE idUsuarioPerfil = :idUsuarioPerfil";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new UsuariosperfilesDTO();
            $tmpDto->setIdUsuarioPerfil((int) $usuariosperfilesDto->getIdUsuarioPerfil());

            $tmp = $this->selectUsuariosperfiles($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
