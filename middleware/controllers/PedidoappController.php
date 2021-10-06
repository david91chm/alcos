<?php

namespace rest\controllers;

use yii;
use yii\rest\ActiveController;

class PedidoappController extends ActiveController {

    public $modelClass = 'backend\models\Pedido';

    protected function verbs() {
        return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
        ];
    }

}
