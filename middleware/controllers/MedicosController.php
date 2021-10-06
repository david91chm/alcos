<?php

namespace middleware\controllers;

use yii;
use yii\rest\ActiveController;
use backend\modules\user\models\User;
use yii\data\ActiveDataProvider;
use middleware\models\Movilperfiles;

class MedicosController extends ActiveController {

    public $modelClass = 'middleware\models\Movilperfiles';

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
       // unset($actions['delete']);
        unset($actions['create']);
       // unset($actions['update']);
        //unset($actions['view']);
        unset($actions['index']);
        return $actions;
    }

    public function actionIndex(){
        $idp = 1;
        $users = [];
		$tipo = 5; 
		$q = \backend\modules\user\models\Personas::find();
		$q->alias("p")
    		->innerJoin("alcos_pertence_especialidad pe", "pe.persona_id=p.idp")
    		->innerJoin("dmc_user u", "p.idp=u.persona_id")
    		->innerJoin("alcos_pertenece_unegocio pun", "pun.usuario_id=u.idu");
		if (isset($idp)) {
		//	$q->andWhere(["pun.unidad_negocio_id" => $idp]);
		}else{
		   // $q->andWhere(["pun.unidad_negocio_id" => 0]);
		}
		if (isset ( $_GET["ides"] )) {
		//	$q->andWhere(["pe.especialidad_id"=>$_GET["ides"]]);
		}
		return $dataProvider = new \yii\data\ActiveDataProvider ([ 
			'query' => $q,
			'sort' => [ 
				'defaultOrder' => [ 
					'orden' => SORT_ASC
				]
			]
		]);
    }
    
    public function actionCreate(){
        $data = Yii::$app->request->post();
        $idp = $data['id'];
        $es = new \backend\models\Especialidad ();
		$especialidades = $es->find ()
		->alias("es")
		->innerJoin("alcos_pertence_especialidad pes", "pes.especialidad_id=es.id")
		->groupBy(["es.id"])->all ();
		$lugar = new \backend\models\Lugar ();
		$dep = $lugar->find ()->andFilterWhere ( [ 
			'tipolugar_id' => 2,
			'lugar_id' => 1
		] );
		$depto = $dep->all ();
		$un = new \backend\models\Unidadnegocio ();
		$unneg = $un->find ()->where ( 'unidadnegocio_id IS NULL' );
		$unidadnegocio = $unneg->all();
		//unset($unidadnegocio[0]);
		$users = [ ];
		$tipo = 5;
		$q = \backend\modules\user\models\Personas::find();
		$q->alias("p")
		->innerJoin("alcos_pertence_especialidad pe", "pe.persona_id=p.idp")
		->innerJoin("dmc_user u", "p.idp=u.persona_id")
		->innerJoin("alcos_pertenece_unegocio pun", "pun.usuario_id=u.idu");
		if ($idp) {
			$q->andWhere(["pun.unidad_negocio_id"=>$idp]);
		}
		else
			$q->andWhere(["pun.unidad_negocio_id"=>0]);
		if (isset ( $_POST["ides"] )) {
			$q->andWhere(["pe.especialidad_id"=>$_GET ["ides"]]);
		}
		$dataProvider = new \yii\data\ActiveDataProvider ( [ 
			'query' => $q,
			'sort' => [ 
				'defaultOrder' => [ 
					'orden' => SORT_ASC
				]
			]
		] );
		return  [ 
			'unidadnegocio' => $unidadnegocio,
			'especialidades' => $especialidades
		] ;
    }

    public function actionSearch() {
            $query = Movilperfiles::find();
            if ($_GET['unidadid'] != 0) {
    			$query->andWhere(["unidadid"=>$_GET['unidadid']]);
    		}
    		if ($_GET['espeid'] != 0) {
    			$query->andWhere(["espeid"=>$_GET['espeid']]);
    		}
            return new ActiveDataProvider([
                'query' => $query
            ]);
    }
}
