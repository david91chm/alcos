<?php

namespace rest\controllers;

use yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
use backend\models\Producto;

class CuentasController extends ActiveController {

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
        unset($actions['index']);
        unset($actions['view']);
        unset($actions['create']);
        unset($actions['delete']);
        return $actions;
    }

    public function actionIndex() {
        return 1;
    }

    public function actionCreate() {
        /*$cartv = new ValidaCart;
        $data = Yii::$app->request->post();
        $vect = json_decode($data['carlist'], true);
        $user = User::findOne($data['user']);
        $validateCart = $cartv->validateCart($user, $vect, $data['idproducto'], $data['cantidad']);
        return $validateCart;*/
    }

}
