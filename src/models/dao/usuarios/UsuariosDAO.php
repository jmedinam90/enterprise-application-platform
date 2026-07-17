<?php

namespace app\models\dao\usuarios;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\usuarios\UsuariosDTO;
use app\helpers\SessionHelper;

class UsuariosDAO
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

    public function insertUsuarios($usuariosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($usuariosDto->getIdPersona() !== null && $usuariosDto->getIdPersona() !== "") {
            $params[":idPersona"] = [$usuariosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getUsuario() !== null && $usuariosDto->getUsuario() !== "") {
            $params[":usuario"] = [$usuariosDto->getUsuario(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getPasswd() !== null && $usuariosDto->getPasswd() !== "") {
            $params[":passwd"] = [$usuariosDto->getPasswd(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getActivo() !== null && $usuariosDto->getActivo() !== "") {
            $params[":activo"] = [$usuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO usuarios (idPersona, usuario, passwd, activo) VALUES (:idPersona, :usuario, :passwd, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new UsuariosDTO();
            $tmpDto->setIdUsuario((int) $this->cnx->lastInsertId());

            $tmp = $this->selectUsuarios($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectUsuarios($usuariosDto, $connect = null, $opts = [], $login = false)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($usuariosDto->getIdUsuario() !== null && $usuariosDto->getIdUsuario() !== "") {
            $where[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$usuariosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getIdPersona() !== null && $usuariosDto->getIdPersona() !== "") {
            $where[] = "idPersona = :idPersona";
            $params[":idPersona"] = [$usuariosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getUsuario() !== null && $usuariosDto->getUsuario() !== "") {
            $where[] = "usuario = :usuario";
            $params[":usuario"] = [$usuariosDto->getUsuario(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getPasswd() !== null && $usuariosDto->getPasswd() !== "") {
            $where[] = "passwd = :passwd";
            $params[":passwd"] = [$usuariosDto->getPasswd(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getIntentosFallidos() !== null && $usuariosDto->getIntentosFallidos() !== "") {
            $where[] = "intentosFallidos = :intentosFallidos";
            $params[":intentosFallidos"] = [$usuariosDto->getIntentosFallidos(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getBloqueado() !== null && $usuariosDto->getBloqueado() !== "") {
            $where[] = "bloqueado = :bloqueado";
            $params[":bloqueado"] = [$usuariosDto->getBloqueado(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getBloqueadoHasta() !== null && $usuariosDto->getBloqueadoHasta() !== "") {
            $where[] = "bloqueadoHasta = :bloqueadoHasta";
            $params[":bloqueadoHasta"] = [$usuariosDto->getBloqueadoHasta(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getUltimoLogin() !== null && $usuariosDto->getUltimoLogin() !== "") {
            $where[] = "ultimoLogin = :ultimoLogin";
            $params[":ultimoLogin"] = [$usuariosDto->getUltimoLogin(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getHabilitado() !== null && $usuariosDto->getHabilitado() !== "") {
            $where[] = "habilitado = :habilitado";
            $params[":habilitado"] = [$usuariosDto->getHabilitado(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getActivo() !== null && $usuariosDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$usuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getFechaRegistro() !== null && $usuariosDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$usuariosDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getFechaModificacion() !== null && $usuariosDto->getFechaModificacion() !== "") {
            $where[] = "fechaModificacion = :fechaModificacion";
            $params[":fechaModificacion"] = [$usuariosDto->getFechaModificacion(), \PDO::PARAM_STR];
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

        $allowedFields = ["idUsuario", "idPersona", "usuario", "passwd", "intentosFallidos", "bloqueado", "bloqueadoHasta", "ultimoLogin", "habilitado", "activo", "fechaRegistro", "fechaModificacion"];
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

        $query = "SELECT idUsuario, idPersona, usuario, passwd, intentosFallidos, bloqueado, bloqueadoHasta, ultimoLogin, habilitado, activo, fechaRegistro, fechaModificacion FROM usuarios";

        if (!$login) {
            SessionHelper::isLogged();
    
            $esRoot = isset($_SESSION['user']['perfiles'])
                && in_array('ROOT', array_column($_SESSION['user']['perfiles'], 'nombrePerfil'));
    
            if (!$esRoot) {
                $where[] = "idUsuario <> 1";
            }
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
                $r = new UsuariosDTO();
                $r->setIdUsuario($row["idUsuario"]);
                $r->setIdPersona($row["idPersona"]);
                $r->setUsuario($row["usuario"]);
                $r->setPasswd($row["passwd"]);
                $r->setIntentosFallidos($row["intentosFallidos"]);
                $r->setBloqueado($row["bloqueado"]);
                $r->setBloqueadoHasta($row["bloqueadoHasta"]);
                $r->setUltimoLogin($row["ultimoLogin"]);
                $r->setHabilitado($row["habilitado"]);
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

    public function updateUsuarios($usuariosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($usuariosDto->getIdUsuario() !== null && $usuariosDto->getIdUsuario() !== "") {
            $params[":idUsuario"] = [$usuariosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getIdPersona() !== null && $usuariosDto->getIdPersona() !== "") {
            $set[] = "idPersona = :idPersona";
            $params[":idPersona"] = [$usuariosDto->getIdPersona(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getUsuario() !== null && $usuariosDto->getUsuario() !== "") {
            $set[] = "usuario = :usuario";
            $params[":usuario"] = [$usuariosDto->getUsuario(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getPasswd() !== null && $usuariosDto->getPasswd() !== "") {
            $set[] = "passwd = :passwd";
            $params[":passwd"] = [$usuariosDto->getPasswd(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getIntentosFallidos() !== null && $usuariosDto->getIntentosFallidos() !== "") {
            $set[] = "intentosFallidos = :intentosFallidos";
            $params[":intentosFallidos"] = [$usuariosDto->getIntentosFallidos(), \PDO::PARAM_INT];
        }

        if ($usuariosDto->getBloqueado() !== null && $usuariosDto->getBloqueado() !== "") {
            $set[] = "bloqueado = :bloqueado";
            $params[":bloqueado"] = [$usuariosDto->getBloqueado(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getBloqueadoHasta() !== null && $usuariosDto->getBloqueadoHasta() !== "") {
            $set[] = "bloqueadoHasta = :bloqueadoHasta";
            $params[":bloqueadoHasta"] = [$usuariosDto->getBloqueadoHasta(), \PDO::PARAM_STR];
        } else {
            $set[] = "bloqueadoHasta = :bloqueadoHasta";
            $params[":bloqueadoHasta"] = [NULL, \PDO::PARAM_NULL];
        }

        if ($usuariosDto->getUltimoLogin() !== null && $usuariosDto->getUltimoLogin() !== "") {
            $set[] = "ultimoLogin = :ultimoLogin";
            $params[":ultimoLogin"] = [$usuariosDto->getUltimoLogin(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getHabilitado() !== null && $usuariosDto->getHabilitado() !== "") {
            $set[] = "habilitado = :habilitado";
            $params[":habilitado"] = [$usuariosDto->getHabilitado(), \PDO::PARAM_STR];
        }

        if ($usuariosDto->getActivo() !== null && $usuariosDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$usuariosDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $set[] = "fechaModificacion = CURRENT_TIMESTAMP";

        $query = "UPDATE usuarios SET " . implode(", ", $set) . " WHERE idUsuario = :idUsuario";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new UsuariosDTO();
            $tmpDto->setIdUsuario((int) $usuariosDto->getIdUsuario());

            $tmp = $this->selectUsuarios($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
