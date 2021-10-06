<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\Personas;
use backend\modules\user\models\User;

class ServispersonController extends ActiveController {

    public $modelClass = 'backend\modules\user\models\Personas';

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
        $person = new Personas();
        $person->load(Yii::$app->request->post(), '');
        $person->medio = 1;
        $person->save();
        return $person;
    }

}
