<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Producto;

class ProductoController extends ActiveController {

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
        $sql = "CALL productoId($id)";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
        /* $valor = explode("777",$id);
          $model = new Producto;
          return $model->productoid((int)bindec($valor[0]), (int)bindec($valor[1])); */
    }

}
