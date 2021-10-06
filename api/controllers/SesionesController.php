<?php 
namespace api\controllers;
use yii;
use yii\rest\ActiveController;
use backend\models\Sesiones;

class SesionesController extends ActiveController {
    public $modelClass = 'backend\models\Sesiones';
	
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
        //unset($actions['view']);
        return $actions;
    }	
}















