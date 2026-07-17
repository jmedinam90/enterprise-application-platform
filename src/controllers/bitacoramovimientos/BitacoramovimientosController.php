<?php

namespace app\controllers\bitacoramovimientos;

use app\models\dao\bitacoramovimientos\BitacoramovimientosDAO;
use app\models\dto\bitacoramovimientos\BitacoramovimientosDTO;

use app\helpers\SessionHelper;
use app\helpers\ControllerHelper;

class BitacoramovimientosController
{
    public function __construct() { }

    public function agregarBitacora($cveAccion, $estatus, $txtAccion, $tipo, $observaciones = null, $observacionPrevia = null, $extraData = null, $usarSesion = false, $connect = null)
    {
        $bitacoraDao = new BitacoramovimientosDAO();
        $bitacoraDto = new BitacoramovimientosDTO();

        $bitacoraDto->setCveAccion($cveAccion);
        $bitacoraDto->setTxtAccion($txtAccion);
        $bitacoraDto->setEstatus($estatus);
        $bitacoraDto->setTipo($tipo);
        $bitacoraDto->setActivo('S');

        if ($tipo === 'JSON') {
            $data = [];
            $CtrlHelper = new ControllerHelper();
            if ($observaciones !== '') {
                if (isset($observaciones[0]) && is_object($observaciones[0])) {
                    $rsptArray = $CtrlHelper->dataToArray($observaciones);
                } else {
                    $rsptArray = $observaciones;
                }

                if ($observacionPrevia !== null && $observacionPrevia !== '') {
                    if (isset($observacionPrevia[0]) && is_object($observacionPrevia[0])) {
                        $rsptPrevia = $CtrlHelper->dataToArray($observacionPrevia);
                    } else {
                        $rsptPrevia = $observacionPrevia;
                    }

                    $data['table'] = $extraData['table'];
                    $data['id'] = $extraData['id'];

                    if(isset($extraData["claveSistema"])) {   
                        $data['claveSistema'] = $extraData["claveSistema"];
                    }

                    if (isset($extraData['extra'])) {
                        $rsptArray[] = $extraData['extra'];
                    }

                    $data['previo'] = $rsptPrevia;
                    $data['nuevo'] = $rsptArray;
                } else {
                    $data['data'] = $rsptArray;
                    if ($extraData !== null) {
                        $data['data'][] = $extraData;
                    }
                }
                $bitacoraDto->setObservaciones(json_encode($data));
            } else {
                $bitacoraDto->setObservaciones('Error en el envio del dto');
            }
        } else if ($tipo === 'TEXTO') {
            $bitacoraDto->setObservaciones($observaciones);
        }

        if ($usarSesion) {
            SessionHelper::startSession();

            $bitacoraDto->setIdUsuario($_SESSION['user']['idUsuario'] ?? null);
            $bitacoraDto->setIpOrigen($_SESSION['ipOrigen'] ?? null);
        } else if ((int) $cveAccion === 1) {
            $bitacoraDto->setIdUsuario($observaciones[0]->getIdUsuario());
            $bitacoraDto->setIpOrigen($extraData['ipOrigen']);
        } else {
            $bitacoraDto->setIdUsuario($extraData['idUsuario']);
            $bitacoraDto->setIpOrigen($extraData['ipOrigen']);
        }
        
        return $bitacoraDao->insertBitacoraMovimientos($bitacoraDto, $connect);
    }
}
