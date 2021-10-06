<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;
use yii\filters\auth\QueryParamAuth;

class CarritoController extends ActiveController {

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

    public function init() {
        parent::init();
        \Yii::$app->user->enableSession = false;
    }

    public static function allowedDomains() {
        return [$_SERVER["REMOTE_ADDR"], 'http://localhost:8100', '*'];
    }
    public function actionIndex(){
        return true;
    }

    public function behaviors() {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'tokenParam' => 'accesstoken',
            'class' => QueryParamAuth::className(),
        ];
        return array_merge($behaviors, [
            'corsFilter' => [
                'class' => \yii\filters\Cors::className(),
                'cors' => [
                    'Origin' => static::allowedDomains(),
                    'Access-Control-Request-Method' => ['POST', 'GET', 'OPTIONS'],
                    'Access-Control-Allow-Credentials' => true,
                    'Access-Control-Max-Age' => 100000,
                    'Access-Control-Allow-Headers' => ['authorization', 'X-Requested-With', 'content-type', 'some_custom_header']
                ],
            ],
        ]);
        return $behaviors;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $pr = new \backend\models\Promocion();
        //print '<pre>';
        //print_r($data["items"]); exit();
        return $pr->validatePromo($data["items"]);
    }

}
