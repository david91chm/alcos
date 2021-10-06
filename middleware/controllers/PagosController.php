<?php

namespace middleware\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
use yii\filters\auth\QueryParamAuth;
use yii\helpers\Url;

class PagosController extends ActiveController {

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
    
    public function actionAnularpago() {
		$user = Yii::$app->user->identity;
        $data = Yii::$app->request->post();
		$model = \backend\models\Cobros::findOne(['id'=>$data['idpago'], 'user_id'=>$user->idu]);
		$pago = $model->getStatusPay();
		if($pago->deletPaySip()){
			$model->delete();
			return true;
		}else{
		    return false;
		}
	}
	
    public function actionCreate() {
        $user = Yii::$app->user->identity;
        $data = Yii::$app->request->post();
		$model = \backend\models\Pedido::findOne(['id' => $data['idpago'], 
		    'usuario_id' => $user->idu]);
		$pago = $model->getStatusPay();
		if($pago->deletPaySip()){
			$model->delete();
			return true;
		}else{
		    return false;
		}
	}
	
    public function actionView($id){
        $sql = 'SELECT * FROM alcos_pagos WHERE razonPago_id = :id AND razonPago = 1';
        return Yii::$app->db->createCommand($sql, [":id"=>$id])->queryAll();
    }
    
    public function actionUpdate($id) {
        $user = User::findOne(Yii::$app->user->identity->id);
        $data = Yii::$app->request->post();
        $metodoPago = $data["metodoPago"]; // 1 = SIP CODE QR º///º 2 = KHIPU
        $model = \backend\models\Pedido::findOne($id);
        $pg = new \backend\models\Pago;
        $pago = $pg->findOne(["razonPago_id" => $model->id, 'razonPago' => 1]);
        if ($pago !== null) {
            if ($pago->estado == 1) {
                if ($pago->metodoPago == 1) {
                    $qrImg = Yii::$app->request->baseUrl . "/media/qrPagado.png";
                    $desc = '<img src="' . $qrImg . '" alt="' . $pago->glosa . '" />';
                } elseif ($pago->metodoPago == 2)
                    $desc = '<h3>Pagado</h3><p>con: <img src=\"' . Yii::$app->request->baseUrl . '/media/pay_khipu_logo.png\" alt=\"\" /></p>';
                $dirUrl = Url::to(["/account/detallepedido", "id" => $model->id]);
                return ['dirUrl' => $dirUrl, 'desc' => $desc];
            } else {
                if ($pago->metodoPago == 1) {
                    return $pg->pagoSipVerify($pago);
                } elseif ($pago->metodoPago == 2) {
                    $info = json_decode($pago->atributosPago, TRUE);
                    $data = $pg->pagoKhipuVerify($pago->razonPago, $pago->razonPago_id, $info);
                    return json_encode($data);
                }
            }
            exit();
        }
        $monto = $model->getTotalPago($model->id);
        $glosa = "Compra de " . $model->getNroItem($model->id) . " productos";
        if ($metodoPago == 1) {
            return $pg->pagoSip(1, $model->id, $monto, $glosa);
        } elseif ($metodoPago == 2) {
            return $pg->pagoKhipu(1, $model->id, $monto, $glosa, $user->persona);
        }
        exit();
    }

}
