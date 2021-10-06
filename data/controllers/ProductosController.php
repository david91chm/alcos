<?php

namespace data\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Promocion;
use backend\models\Detalles;

class ProductosController extends ActiveController {

    public $modelClass = 'backend\models\Promociones';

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
        unset($actions['view']);
        unset($actions['update']);
        unset($actions['index']);
        unset($actions['delete']);
        return $actions;
    }

    public function actionIndex() {
        $sql = "SELECT * FROM `view_productos`";
        return Yii::$app->db->createCommand($sql)->queryAll();
    }

    public function actionCreate() {
        date_default_timezone_set('America/Caracas');
        $data = Yii::$app->request->post();
        $model = new Promocion();
        $model->nombrepromo = $data['Promociones']['nombrepromo'];
        $model->alias = $data['Promociones']['alias'];
        $model->descripcion = $data['Promociones']['descripcion'];
        $model->inicio = $data['Promociones']['inicio'];
        $model->final = $data['Promociones']['final'];
        $model->valoracumulado = $data['Promociones']['valoracumulado'];
        $model->valoracumuladoporcentaje = $data['Promociones']['valoracumuladoporcentaje'];
        $model->estado = $data['Promociones']['estado'];
        $model->tipodepromoid = $data['Promociones']['tipodepromoid'];
        if (!$model->save()) {
            return $model->errors;
        } else {
            $json = strval($data['productosPremioDetalle']);
            $r = json_decode($json);
            // return count($r);
            $retorna = false;
            for ($i = 0; $i < count($r); $i++) {
                $detalle = new Detalles();
                $detalle->codigo = $r[$i]->codigo;
                $detalle->nombre = $r[$i]->nombre;
                $detalle->nombreWeb = 'NULL';
                $detalle->claseId = $r[$i]->clase;
                $detalle->docPdf = $r[$i]->pdf;
                $detalle->precio = $r[$i]->precios;
                $detalle->estado = 1;
                $detalle->puntos = isset($r[$i]->puntos)?$r[$i]->puntos:0;
                $detalle->bitbolId = 0;
                $detalle->cantidad = isset($r[$i]->cantidad)?$r[$i]->cantidad:0;
                $detalle->productosId = $r[$i]->id;
                $detalle->promocionId = $model->id;
                $detalle->lineaId = $r[$i]->linea;
                if (!$detalle->save()) {
                    $retorna = $detalle->errors;
                } else {
                    if (isset($r[$i]->premio)) {
                        /*$premio = new Premios();
                        $premio->nombre = $r[$i]->premio;
                        $premio->cantidad = $r[$i]->cantidadpremio;
                        $premio->productoId = $r[$i]->idpremio;
                        $premio->promocionId = $model->id;
                        $premio->claseId = 0;
                        $premio->nombreWeb = 'NULL';
                        $premio->codigo = 'NULL';
                        if (!$premio->save()) {
                            $retorna = $premio->errors;
                        } else {
                            $retorna = $model->id;
                        }*/
                    } else {
                        $retorna = $model->id;
                    }
                }
            }
            return $retorna;
        }
    }
}
