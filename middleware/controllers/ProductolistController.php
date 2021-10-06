<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use middleware\models\Movilproductos;
use backend\models\Producto;

class ProductolistController extends ActiveController {

    public $modelClass = 'middleware\models\Movilproductos';
    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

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
        /*unset($actions['create']);
        unset($actions['delete']);*/
        return $actions;
    }
    public function actionView($id){
        $model = Producto::findOne($id);
		$query = \backend\models\Archivos::find();
		$query->andWhere(['producto_id' => $id]);
		$query->orderBy(['orden'=>SORT_ASC, 'id'=>SORT_ASC]);
		$dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
        ]);

		$query = \backend\models\Pertenece::find();
		$query->andWhere(['producto_id' => $id]);
		$listSintomas = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
        ]);
		$query = \backend\models\Productoprecio::find();
		$query->andWhere(['producto_id' => $id]);
		$listPrecios = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
        ]);
		$listMuestras=$model->getIdUserMuestras($id);
		$listAtrib=\backend\models\Atributos::find()->all();
		$attrib = [];
		foreach($listAtrib as $key => $at){
        	$attributesAdd=$model->getAtributesExtras($model->id, $at->id);
        	if(count($attributesAdd) > 0){
        		$add="";
        		$lines=[];
        		$textAttr='';
        		foreach($attributesAdd as $k=>$atr){
        			$lines = json_decode($atr["descripcion"]);
        			$textAttr=$atr["descripcion"];
        		}
        		array_push($attrib, [
        			'label'=>$at->titulo,
        			'value'=>$textAttr,
        			'format'=>'raw',
        		]);
        		$add="";
        	}
        }
        return  [
            'producto' => $model,
			'imagenes'=>$dataProvider,
			'listAtrib'=>$attrib,
			'prod' => Movilproductos::findOne($id),
			'precios' =>$listPrecios
        ];
    }

    public function actionIndex() {
        $query = Movilproductos::find();
        return new ActiveDataProvider([
            'query' => $query,
             'pagination' => false
        ]);
    }

    public function actionSearch() {
        $query = Movilproductos::find()
                ->where(['like', 'clase', $_GET['clase'], false]);
        return new ActiveDataProvider([
            'query' => $query
        ]);
    }

    public function actionSearchdata() {
        $query = Movilproductos::find();
        $query->andFilterWhere(['or',
			['like', 'datax', $_GET['datas']]
		]);
        return new ActiveDataProvider([
            'query' => $query
        ]);
    }

    public function actionSearchname() {
        $datasearch = trim($_GET['nombre']);
		$query = Movilproductos::find();
		$query->andFilterWhere(['or',
			['like', 'nombre', $datasearch],
			['like', 'datax', $datasearch],
			['like', 'descripcion', $datasearch],
			['like', 'sintomas', $datasearch]
		])->orderBy(['nombre' => SORT_DESC]);
        return new ActiveDataProvider([
            'query' => $query
        ]);
    }

}
