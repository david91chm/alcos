<?php 
namespace api\controllers;
use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;

class NotificacionesController extends ActiveController {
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
       // unset($actions['view']);
        return $actions;
    }
	
}















