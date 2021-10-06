<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Pedido;
use backend\models\Producto;
use backend\modules\user\models\User;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Users;
use yii\web\NotFoundHttpException;

class ComprobanteController extends ActiveController {

    public $modelClass = 'backend\models\Pedido';
    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items'
    ];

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
    
    public function actionView($id) {
        $user = Yii::$app->user->identity;
        $model = \backend\models\Pedido::findOne(['id' => $id, 'usuario_id' => $user->idu]);
        if ($model === null)
            throw new NotFoundHttpException('No existe contenido.');
        $cartList = \backend\models\Carro::find()->select("alcos_carro.*, (cantidad*precio) AS subtotal, dsc, p.codigo, p.nombre")
                        ->innerJoin('alcos_producto p', 'p.id=alcos_carro.producto_id')->andWhere(['pedido_id' => $id])->asArray()->all();
        if ($model->detallepromocion)
            $model->detallepromocion = json_decode($model->detallepromocion, true);
        $tx = array_column($cartList, 'dsc');    
        $total = array_sum($tx);    
        return [
            'qr'=> $model->getStatusPay(),
            'codCli'=> $user->otros,
            'model' => $model,
            'cartList' => $cartList,
            'total' => round( $total, 2, PHP_ROUND_HALF_UP)
        ];
    }
    

}

?>