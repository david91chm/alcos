<?php

namespace middleware\controllers;

use Yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
use common\models\LoginForm;
use yii\filters\auth\QueryParamAuth;

class SliderController extends ActiveController {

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
	
	public function behaviors() {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'tokenParam' => 'accesstoken',
            'class' => QueryParamAuth::className(),
			'except'=>['view']
        ];
        return array_merge($behaviors, [
            'corsFilter' => [
                'class' => \yii\filters\Cors::className(),
                'cors' => [
                    'Origin' => static::allowedDomains(),
                    'Access-Control-Request-Method' => ['POST', 'GET', 'OPTIONS'],
                    'Access-Control-Allow-Credentials' => true,
                    'Access-Control-Max-Age' => 100000,
                    'Access-Control-Allow-Headers' => ['authorization', 'X-Requested-With', 'content-type', 'some_custom_header']
                ],
            ],
        ]);
        return $behaviors;
    }
	
	public static function allowedDomains() {
        return [$_SERVER["REMOTE_ADDR"], 'http://localhost:8100', '*'];
    }
    
    public function actionView() {
        $items = \backend\models\Banner::find()->where(['tipo'=>'movil'])->all();
        $listSlider = [];
       	foreach ($items as $key=>$item){
			array_push($listSlider, ['image'=>Yii::$app->urlManagerBackend->createAbsoluteUrl("/")."media/banner/".$item->imagen_path]);
		}
		return $listSlider; 
    }
    
    public function actionIndex() {
        	$listSlider = [];
        $user = Yii::$app->user->identity;
        $pr = new \backend\models\Promocion();
		$listPromo = $pr->getActivePromos($listPromo[0]['uid']);
		$items = \backend\models\Banner::find()->where(['tipo'=>'movil'])->all();
	
	//	return $listPromo[0]['uid'];
		
		foreach ($listPromo as $value) {
			if($value["bannermovil"]!=""){
				array_push($listSlider, ['image'=>Yii::$app->urlManagerBackend->createAbsoluteUrl("/")."upload/promo/".$value["bannermovil"]]);
			}
		}
		foreach ($items as $key=>$item){
			array_push($listSlider, ['image'=>Yii::$app->urlManagerBackend->createAbsoluteUrl("/")."media/banner/".$item->imagen_path]);
		}
		return $listSlider;
    }

}
