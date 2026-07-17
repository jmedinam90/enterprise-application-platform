<?php

date_default_timezone_set('America/Mexico_City');

require_once __DIR__ . '/../autoload.php';

session_start();

if (!empty($_SESSION['auth']) && !empty($_SESSION['portal'])) {

    switch ($_SESSION['portal']) {
        case 'SISTEMAS':
            header('Location: /eap/sistemas/index.php');
            exit;

        case 'RH':
            header('Location: /eap/rh/index.php');
            exit;
    }
}

require_once __DIR__ . '/../src/views/auth/PortalSelector.php';
