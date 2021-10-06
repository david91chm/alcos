<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Cobros;
use backend\models\Unidadnegocio;

/**
 * CobrosSeach represents the model behind the search form of `backend\models\Cobros`.
 */
class CobrosSeach extends Cobros
{
    /**
     * @inheritdoc
    */
	public $fini, $ffin;
    public function rules()
    {
        return [
            [['id','codigoSai', 'codigoTransac', 'orden', 'user_id', 'unidadnegocio', 'estado'], 'integer'],
            [['fechaPago'], 'safe'],
            [['codigoSai', 'codigoTransac'], 'number'],
        	[['fini', 'ffin'], 'date', 'format'=>'php:Y-m-d', 'message'=>'Formato no válido']
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Cobros::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
        ]);
        $user = Yii::$app->user->identity;
        $query->leftJoin('alcos_pertenece_unegocio pu', 'alcos_cobros.user_id = pu.usuario_id');
        if($user->tipo_user!=1){
        	$listUn = Unidadnegocio::getUNList($user);
        	$idun =  array_column($listUn, 'id');
        	$query->andWhere(['in', 'pu.unidad_negocio_id', $idun]);
        }

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        //$cod = $this->user_id?$this->user_id:'';
        $codCli = $this->user_id;
        if($this->user_id){
        	$this->user_id = null;
        	$usr = \backend\modules\user\models\User::findOne(['otros'=>$codCli]);
        	if($usr){
        		$this->user_id = $usr->idu;
        	}
        }
		
        $list = [];
        if($this->unidadnegocio){
        	$query->andWhere(['pu.unidad_negocio_id'=>$this->unidadnegocio]);
        }
        $query->andFilterWhere([ 'in', 'user_id', $list ]);
        // grid filtering conditions
        $query->andFilterWhere([
            //'id' => $this->id,
            //'fechaPago' => $this->fechaPago,
            //'codigoPago' => $this->codigoPago,
            //'tipoTjt' => $this->tipoTjt,
            //'nroTjt' => $this->nroTjt,
        	'user_id' => $this->user_id,
            'estado' => $this->estado,
        	'codigoTransac' => $this->codigoTransac,
        ]);
        $query->andFilterWhere(['between', 'date(fechaPago)', $this->fini, $this->ffin]);
        $this->user_id = $codCli;

        return $dataProvider;
    }
}
