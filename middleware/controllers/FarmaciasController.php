<?php

namespace middleware\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

class FarmaciasController extends ActiveController {

    public $modelClass = 'backend\modules\user\models\User';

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
        unset($actions['index']);
        unset($actions['view']);
        return $actions;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $model = new User();
        return $model->filtrofarmaciasrest($data['inicio'], $data['final'], $data['zona'], $data['departamento'], $data["tipoz"], $data["nombre"]);
    }

}
