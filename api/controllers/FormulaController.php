<?php

namespace api\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Clase;

class FormulaController extends ActiveController {

    public $modelClass = 'backend\models\Clase';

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
        return $actions;
    }
	
	public function actionIndex(){
		$arr = array();
		$resultado = array();
		$sql = " call productoslistform(); ";
		$query = Yii::$app->db->createCommand($sql);
		$result = $query->queryAll();
		foreach($result  as $key => $val){
			$valor = explode("|*|",$val["form"]);
			$resultado = array_unique($valor);
			foreach($resultado as $k){
				array_push($arr, array("v"=>$k));	
			}
		}
		return $arr;
	}
}
