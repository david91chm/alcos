<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

class MedicosController extends ActiveController {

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
        unset($actions['index']);
        unset($actions['create']);
        return $actions;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $model = new User();
        return $model->filtromedicosrest($data['inicio'], $data['final'], $data['especialidad'], $data['departamento']);
    }

    public function actionIndex() {
        return '1';
    }

}
