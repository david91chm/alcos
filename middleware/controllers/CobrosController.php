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
use yii\helpers\Url;

class CobrosController extends ActiveController {

    public $modelClass = 'backend\models\Cobros';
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
        //unset($actions['view']);
        return $actions;
    }
    
    public function actionAux($id){
        $sql = 'SELECT * FROM alcos_pagos WHERE razonPago_id = :id and razonPago = 2';
        return Yii::$app->db->createCommand($sql, [":id"=>$id])->queryAll();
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

    public function actionIndex() {
        $user = Yii::$app->user->identity;
        $searchModel = new \backend\models\search\CobrosSeach();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'user_id' => $user->idu
        ]);
        return $dataProvider;
    }

    public function actionFacturas() {
        $user = Yii::$app->user->identity;
        //$user = User::findOne(62);
        $token = md5($user->password);
        $data = [
            'codClient' => $user->otros
        ];
        //print_r($data); exit();
        $saldodeudor = \backend\models\ApiRest::sendPost('service/saldodeudor', $data, $token);
        return $saldodeudor ['response'];
    }

    public function actionGenerarPago() {
        //https://herramientas-online.com/generador-tarjeta-credito-cvv.php
        //https://www.vccgenerator.com/es/validador-de-tarjeta-de-credito.php
        $user = Yii::$app->user->identity;
        //$user = User::findOne(62);
        $data = Yii::$app->request->post();
        /* print '<pre>';
          print_r($data); exit(); */
        $payItem = [];
        $model = new \backend\models\Cobros();
        $model->fechaPago = date("Y-m-d H:i:s");
        $model->estado = 0;
        $model->user_id = $user->idu;
        $payItem = $data["payItem"];
        $sumTotal = $data["Total"];
        //print $sumTotal; exit();
        //$cobroItem = new \backend\models\CobrosItem;
        if ($model->save()) {
            foreach ($payItem as $key => $val) {
                $fr = \DateTime::createFromFormat('d/m/Y', $val["freg"]);
                $fv = \DateTime::createFromFormat('d/m/Y', $val["fvto"]);
                $cItm = new \backend\models\CobrosItem;
                $cItm->nroCxC = $val["ncpg"];
                $cItm->fechaReg = $fr->format("Y-m-d");
                $cItm->fechaVto = $fv->format("Y-m-d");
                $cItm->importeTotal = $val["impt"];
                $cItm->saldoImporte = $val["sald"];
                $cItm->nroAutoriz = $val["nord"];
                $cItm->nroFac = $val["nfac"];
                if ($sumTotal > 0) {
                    if ($sumTotal >= $val["sald"]) {
                        //print "> ".$val["sald"];
                        $cItm->monto = $val["sald"];
                        $sumTotal = $sumTotal - $val["sald"];
                    } else {
                        //print "< ".$val["sald"];
                        $cItm->monto = $sumTotal;
                        $sumTotal = $sumTotal - $val["sald"];
                    }
                    //$cItm->monto = $val["sald"];

                    $cItm->cobros_id = $model->id;
                    $cItm->save();
                    $cItm = null;
                }
            }
            return $model;
        }
    }

    public function actionPagarFactura() {
        $userx = Yii::$app->user->identity;
        $user = User::findOne($userx->id);
        $data = Yii::$app->request->post();
        $id = $data["id"];
        $metodoPago = $data["metodoPago"];
        $model = \backend\models\Cobros::findOne($id);
        $sql = "SELECT * FROM alcos_cobros_item WHERE cobros_id = " . $model->id;
        $payItem = Yii::$app->db->createCommand($sql)->queryAll();
        $pg = new \backend\models\Pago;
        $pago = $pg->findOne(["razonPago_id" => $model->id, "razonPago" => 2]);
        if ($pago !== null) {
            $desc = "Cargando";
            if ($pago->estado == 1) {
                $metodo = 0;
                if ($pago->metodoPago == 1) {
                    $qrImg = Yii::$app->request->baseUrl . "/media/qrPagado.png";
                    $desc = "<img src=" . $qrImg . " alt=" . $pago->glosa . " />";
                    $metodo = 1;
                } elseif ($pago->metodoPago == 2) {
                    $metodo = 2;
                    $desc = "<h3>Pagado</h3><p>con: <img src=" . Yii::$app->request->baseUrl . "/media/pay_khipu_logo.png" . " alt=" . $pago->glosa . " /></p>";
                }
                $dirUrl = Url::to(["/account/detallepago", "id" => $model->id]);
                $data = ["dirUrl" => $dirUrl, "desc" => $desc, "metodo" => $metodo];
                return $data;
            } else {
                if ($pago->metodoPago == 1) {
                    $response = $pg->pagoSipVerify($pago);
                    $response["metodo"] = 1;
                    return $response;
                } elseif ($pago->metodoPago == 2) {
                    $info = json_decode($pago->atributosPago, TRUE);
                    $response = $pg->pagoKhipuVerify($pago->razonPago, $pago->razonPago_id, $info);
                    $response["metodo"] = 2;
                    return $response;
                }
                //return 'Esperando confirmación';
            }
            exit();
        }
        /* print '<pre>';
          print_r($payItem);
          exit(); */
        $list = array_column($payItem, "monto");
        $monto = array_sum($list);
        $glosa = "Pago de cuentas por cobrar " . count($payItem) . " facturas";

        if ($metodoPago == 1) {
            //print_r($user->persona); exit();
            $response = $pg->pagoSip(2, $model->id, $monto, $glosa);
            $response["metodo"] = $metodoPago;
            return $response;
        } elseif ($metodoPago == 2) {
            //print_r($user->persona); exit();
            $response = $pg->pagoKhipu(2, $model->id, $monto, $glosa, $user->persona);
            $response["metodo"] = $metodoPago;
            return $response;
        }

        exit();
    }

}

?>