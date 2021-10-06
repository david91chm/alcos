<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Producto;

class ProductolistController extends ActiveController {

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
        unset($actions['create']);
        return $actions;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $sql = "CALL productoslist(" . $data['ini'] . ", " . $data['fin'] . ")";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
    }
}
