<?php

namespace middleware\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
use common\models\LoginForm;

class LoginController extends ActiveController {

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
        unset($actions['view']);
        unset($actions['update']);
        unset($actions['index']);
        unset($actions['delete']);
        return $actions;
    }

    public static function findIdentityByAccessToken($token, $type = null) {
        return User::findOne(['accesstoken' => $token]);
    }

    private function getUniqueAccessToken() {
        $resultado = md5(Yii::$app->security->generateRandomString() . '_' . time());
        $identity = $this->findIdentityByAccessToken($resultado);
        if ($identity) {
            $resultado = $this->getUniqueAccessToken();
        }
        return $resultado;
    }

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $model = new LoginForm ();
        $model->attributes = $data;
        if ($model->login()) {
            $user = Yii::$app->user->identity;
            $token = $this->getUniqueAccessToken();
            $data = [
                'username' => $user->username,
                'codClient' => $user->otros,
                'token' => md5($user->password)
            ];
            $ux = User::findOne($user->idu);
            $ux->accesstoken = $token;
            $ux->save();
            $idu = $user->idu;
            $loginWS = \backend\models\ApiRest::sendPost('site/login', $data);
            return $user;
        }
    }

}
