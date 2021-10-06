<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;
use yii\filters\auth\QueryParamAuth;

class InstrockController extends ActiveController {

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
        $user = Yii::$app->user->identity;
        $dataparam = Yii::$app->request->post();
        if (isset($dataparam["producto_id"]) && isset($dataparam["cantidad"])) {
            try {
                $pd_id = $dataparam["producto_id"];
                $cant = $dataparam["cantidad"];
                $pd = \backend\models\Producto::findOne($pd_id);
                $stockCode = \backend\models\Unidadnegocio::getUnidadNegocio($user->idu);
                $data = [
                    'qty' => $cant,
                    'codeProd' => $pd->codigo,
                    'stockId' => $stockCode
                ];
                $token = md5($user->password);
                $response = \backend\models\ApiRest::sendPost('service/checktock', $data, $token);
                
                if (isset ( $response ['response'] )) {
    				if ($response ['response'] == 1) {
    					return $pd->getPrecio($pd_id);
    				} else {
    					return $response ['response'];
    					// print_r($textMsg); exit();
    				}
    			} else {
    				return $response ['messagge'];
    			}
                //return $response;
            } catch (\Exception $e) {
                return false;
            }
        }
    }

}
