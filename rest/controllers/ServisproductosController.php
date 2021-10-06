<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\models\Producto;

class ServisproductosController extends ActiveController {

    public $modelClass = 'backend\models\Producto';

    protected function verbs() {
        return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
        ];
    }

    public function actions() {
        $actions = parent::actions();
        unset($actions['view']);
        return $actions;
    }

    public function actionView($id) {
        $model = new Producto;
        return $model->productosall($id);
    }

}
