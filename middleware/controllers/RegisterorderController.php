<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;
use yii\filters\auth\QueryParamAuth;

class RegisterorderController extends ActiveController {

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
        $arr = Yii::$app->request->post();
        $listSt = array_column($arr['items'], "subtotal");
        $total = array_sum($listSt);
        $datax = [
            'codClient' => $user->otros,
            'total' => $total
        ];
        $token = md5($user->password);
        $response = \backend\models\ApiRest::sendPost('service/validatecart', $datax, $token);
        //if($response['response'] != 'true'){
        if(isset($response["response"]) && $response["response"]===true){
            return $response;
        }
        $pr = new \backend\models\Promocion();
        $promadesc = $pr->validatePromo($arr['items']);
        $proxdesc = $promadesc['cart'];
        $promo = $promadesc['promo'];
        $pedido = new \backend\models\Pedido();
        $pedido->fecha_pedido = Date("Y-m-d H:i:s");
        $pedido->para_fecha = Date("Y-m-d");
        $pedido->medio = 0;
        $pedido->codigo = $pedido->getAliasId();
        $pedido->estado = 0;
        $pedido->usuario_id = $user->idu;
        $pedido->attributes = $arr['header'];
        if(isset($arr['cantProds'])){ 
			foreach ($promo as $key=>$prm) {
				if(isset($prm["content"]["listProductos"])) 
					$promo[$key]["content"]["listProductos"] = $arr['cantProds'];
			}
		}
        if (count($promo) > 0) {
            foreach ($promo as $key => $prm)
                if (isset($prm["content"]["code"]))
                    $promo[$key]["content"]["code"] = $pedido->genCode();
            $pedido->detallepromocion = json_encode($promo);
            $pedido->entregadoPromo = 0;
        }
        if ($pedido->save()) {
            foreach ($arr['items'] as $key => $cart) {
                $carro = new \backend\models\Carro();
                $carro->pedido_id = $pedido->id;
                $carro->producto_id = $cart['idp'];
                $carro->cantidad = $cart['q'];
                $carro->precio = $cart['price'];
                if (isset($proxdesc[$key]["dsc"]))
                    $carro->dsc = $proxdesc[$key]["dsc"];
                $carro->save();
            }
            return $pedido;
        }
        return $pedido->getErrors();
    }

}
