<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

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

    public function actionCreate() {
        $post = Yii::$app->request->post();
        $email = $post['email'];
        $password = $post['password'];
        $hashx = Yii::$app->db->createCommand('SELECT auth_key FROM dmc_user WHERE username=:email')
                ->bindValue(':email', $email)
                ->queryOne();
        $salt = $hashx['auth_key'];
        $post = Yii::$app->db->createCommand('SELECT idu, username, tipo_user, persona_id, status, concat(auth_key, "/", rand()) auth_key FROM dmc_user WHERE username=:email AND status=1 AND password=:password')
                ->bindValue(':email', $email)
                ->bindValue(':password', crypt($password, crypt($password, '$2y$10$' . $salt)))
                ->queryOne();

        if ($post['persona_id'] != null) {
            $user = Yii::$app->db->createCommand('CALL usuario(' . $post['persona_id'] . ')')->queryOne();
        } else {
            $user = 'false';
        }
        return $user;
    }

}
