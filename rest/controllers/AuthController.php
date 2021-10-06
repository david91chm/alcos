<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

class AuthController extends ActiveController {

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
        unset($actions['create']);
        unset($actions['index']);
        return $actions;
    }

    private function confirmacion($email) {
        return Yii::$app->mailer->compose()
                        ->setFrom($email)
                        ->setTo($email)
                        ->setSubject('Alcos Bolivia')
                        ->setTextBody('Alcos te da la bienvenida')
                        ->setHtmlBody('<b>CREASTE TU CUENTAS EN ALCOS.....</b>')
                        ->send();
    }

    public function actionCreate() {
        $model = new User();
        $model->load(Yii::$app->request->post(), '');
        $salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
        $salt = strtr($salt, array('+' => '.'));
        $hash = crypt($model->contrasena1, '$2y$10$' . $salt);
        $model->password = $hash;
        $model->contrasena1 = $hash;
        $model->contrasena2 = $hash;
        $model->auth_key = $salt;
        $model->scenario = 'login';
        $model->save();
        return $model;
    }

}
