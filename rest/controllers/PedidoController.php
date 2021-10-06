<?php

namespace rest\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Pedido;
use backend\models\Producto;
use backend\modules\user\models\User;

class PedidoController extends ActiveController {

    public $modelClass = 'backend\models\Pedido';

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