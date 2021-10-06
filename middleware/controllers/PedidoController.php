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

class PedidoController extends ActiveController {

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
    
    public function actionIndex(){
        $user = Yii::$app->user->identity;
		$searchModel = new \backend\models\search\PedidoSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		return $dataProvider->query->andWhere([ 
			'alcos_pedido.usuario_id' => $user->idu
		])->orderBy(['id' => SORT_DESC])->all();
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
        return [
            'model' => $model,
            'cartList' => $cartList
        ];
    }
    
    public function actionCreate() {
        $data = Yii::$app->request->post();
        $arrpedido = $data['pedido'];
        $pedi = $arrpedido;
        $pedidox = json_decode($pedi);
        $pedido = new Pedido();
        $user = new User();
        $pedido->usuario_id = (int) $data['iduser'];
        $pedido->codigo = date("U");
        $pedido->para_fecha = $data['fecha'];
        $pedido->estado = 0;
        $pedido->ciudad_id = 1;
        $pedido->medio = 1;
        $datauser = $user->getUserdata((int) $data['iduser']);
        $typeuser = $datauser[0]["tipo_user"];
        if ($pedido->save()) {
            $px = $pedido->id;
            foreach ($pedidox as $key => $val) {
                $sql = "SELECT precio(:tipo, :idp) AS precio;";
                $query = Yii::$app->db->createCommand($sql);
                $query->bindParam(":tipo", $typeuser);
                $query->bindParam(":idp", $val->idp);
                $precioenvio = $query->queryAll()[0]["precio"];
                $pedido->insertcarro($val->idp, $val->cantidad, $px, $precioenvio);
            }
            return 1;
        } else {
            $err = $pedido->getErrors();
        }
    }

}

?>