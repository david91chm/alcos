<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;

class ActivacionController extends ActiveController {

    public $modelClass = 'backend\models\Notificaciones';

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
        unset($actions['update']);
        return $actions;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $model = new \frontend\models\ActivateUserForm($data['token']);
        $model->attributes = $data;
        if ($model->validate() && $model->ActivateUser()) {
            return $model;
        } else {
            return $model->getErrors();
        }
    }
}
