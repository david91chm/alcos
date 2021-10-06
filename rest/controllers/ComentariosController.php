<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\models\Comentarios;

class ComentariosController extends ActiveController {

    public $modelClass = 'backend\models\Comentarios';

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
        unset($actions['view']);
        unset($actions['index']);
        return $actions;
    }

    public function actionIndex() {
        return "mickyhermozo72@gmail.com";
    }

    public function respuetas($id) {
        $sql = " SELECT respuesta, fecharegistro FROM `alcos_comentarios` WHERE comentarios_id = " . $id;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function actionView($id) {
        $arr = [];
        $sql = " SELECT c.*, 1 as tipo  FROM `alcos_comentarios` c WHERE c.user_idu = " . $id . " AND c.pregunta != 'null'  ORDER BY c.id DESC ";
        $query = Yii::$app->db->createCommand($sql);
        $result = $query->queryAll();
        foreach ($result as $k => $v) {
            array_push($arr, array(
                "pregunta" => $v["pregunta"],
                "fecharegistro" => $v["fecharegistro"],
                "respuesta" => $this->respuetas($v["id"])//$v["respuesta"]
            ));
        }
        return $arr;
    }

}
