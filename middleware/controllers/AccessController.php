<?php

namespace rest\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;

class AccessController extends ActiveController {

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
	
	public function actionIndex(){
		return [
			"version"=>"0.0.3",
			"xmx" => "Actualiza la APP"
		];
	}

    public function actionCreate() {
        $data = Yii::$app->request->post();
        $password = $data['code'];
        $sql = 'SELECT
					u.auth_key as keyuser
				FROM
					dmc_user u
				INNER JOIN dmc_person p ON
					u.persona_id = p.idp
				INNER JOIN dmc_type_user t ON
					u.tipo_user = t.idtp
				WHERE
					t.idtp = 4 or t.idtp = 5   
					limit 1, 30';
        $person = Yii::$app->db->createCommand($sql)->queryAll();

        foreach ($person as &$valor) {
            $pass = crypt($password, crypt($password, '$2y$10$' . $valor['keyuser']));
            echo $pass . "<br />";
        }



        //return $model;
        /* $sql = 'SELECT
          u.auth_key as keyuser
          FROM
          dmc_user u
          INNER JOIN dmc_person p ON
          u.persona_id = p.idp
          INNER JOIN dmc_type_user t ON
          u.tipo_user = t.idtp
          WHERE
          t.idtp = 4 or t.idtp = 5
          limit 1, 100';
          $person = Yii::$app->db->createCommand($sql)->queryAll();
          return print_r($person); */
    }

}
