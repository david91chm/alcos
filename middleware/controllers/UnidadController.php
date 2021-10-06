<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Unidadnegocio;

class UnidadController extends ActiveController {

    public $modelClass = 'backend\models\Unidadnegocio';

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
        return $actions;
    }

    public function actionIndex() {
        $sql = "SELECT u.*, TRIM(unidadnegocio) as unidadtext FROM alcos_unidadnegocio u WHERE u.unidadnegocio_id is null";
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function actionView($id) {
        $sql = "SELECT * FROM alcos_unidadnegocio WHERE unidadnegocio_id = " . $id;
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $id = $data["id"];
        $tipo = $data["tipo"];
        $x = " ";
        if ($tipo != "null") {
            $x .= " AND per.subzona_id =  " . $tipo;
        }

        if ($id != 0) {
            $x .= " AND uni.unidadnegocio_id = " . $id;
        }


        $sql = "SELECT
					uni.id as id,
					uni.unidadnegocio as unidadnegocio 
				FROM
					alcos_unidadnegocio uni
				INNER JOIN alcos_pertenece_unegocio per ON
					per.zona_id = uni.id
				WHERE
					uni.unidadnegocio_id IS NOT NULL
					" . $x . "
					group by uni.id";
        $query = Yii::$app->db->createCommand($sql);
        return $query->queryAll();
    }

}
