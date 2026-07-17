<?php

namespace app\helpers;

use app\helpers\SessionHelper;

class SessionGuard
{
    public static function check($basePath = '')
    {
        SessionHelper::startSession();
        $contextoEsperado = $_SESSION["system"]["contexto"] ?? '';
        $redirect = $contextoEsperado !== "" ? $contextoEsperado . '/login.php' : "";
        // Construir URL de login dinámico
        $loginUrl = rtrim($basePath, '/') . '/' . $redirect;

        // Validar que exista sesión
        if (!SessionHelper::isLogged()) {
            header("Location: {$loginUrl}");
            exit;
        }

        // Obtener datos de sesión
        $claveSistema = $_SESSION["system"]["claveSistema"] ?? null;
        $contexto = $_SESSION["system"]["contexto"] ?? null;

        // Validar que la sesión sea EAP
        if ($claveSistema !== "EAP") {
            SessionHelper::destroySession();
            header("Location: {$loginUrl}");
            exit;
        }

        // Validar que el contexto coincida
        if ($contexto !== $contextoEsperado) {
            SessionHelper::destroySession();
            header("Location: {$loginUrl}");
            exit;
        }
    }
}
