<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Clase;

class ClaseController extends ActiveController {

    public $modelClass = 'backend\models\Clase';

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
        return $actions;
    }

    public function actionView($id) {
        $sql = "CALL productosearchclaseid($id)";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
    }

    public function actionIndex() {
        $sql = "CALL clase()";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $sql = " CALL productoslistabc('" . $data['texto'] . "')";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        return $result;
    }

}
