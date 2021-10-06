<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Especialidad;

class EspecialidadController extends ActiveController {

    public $modelClass = 'backend\models\Especialidad';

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
        return $actions;
    }

    public function actionView($id) {
        return $id;
    }

    public function actionIndex() {
        $sql = "SELECT e.*, TRIM(e.especialidad) as textesp FROM alcos_especialidad e";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
    }

}
