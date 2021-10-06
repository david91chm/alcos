<?php

namespace rest\controllers;

use yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
class ContactoController extends ActiveController {
    public $modelClass = 'backend\modules\user\models\User';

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
		return [[
			"displayName"=>"GRUPO ALCOS S.A.",
			"name"=>"GRUPO ALCOS S.A.",
			"nickname"=>"",
			"phoneNumbers"=>67003487
		]];
	}

}
