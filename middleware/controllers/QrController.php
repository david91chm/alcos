<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\models\Notificaciones;

class QrController extends ActiveController {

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
        unset($actions['index']);
        unset($actions['view']);
        unset($actions['create']);
        unset($actions['delete']);
        unset($actions['update']);
        return $actions;
    }


    public static function allowedDomains() {
        return ['http://localhost', 'http://localhost:8080'];
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        try {
            $model = new \frontend\models\ActivateUserForm($data['token']);
            $sql = "SELECT * FROM dmc_user u INNER JOIN dmc_person p ON u.persona_id = p.idp WHERE u.password_reset_token = '{$data['token']}';";
    	    $md = Yii::$app->db->createCommand($sql)->queryAll();
    	    if(count($md) > 0){
    	    	return $md;
    	    }else{
    	    	 return false;
    	    }
        } catch (\Exception $e) {
            return false;
        }
    }

}
