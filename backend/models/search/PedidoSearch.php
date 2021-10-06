<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Pedido;
use backend\models\Unidadnegocio;

/**
 * PedidorSearch represents the model behind the search form of `backend\models\Pedido`.
 */
class PedidoSearch extends Pedido
{
    /**
     * @inheritdoc
     */
	public $fini, $ffin;
	public function rules()
	{
		return [
			[['id', 'usuario_id', 'pedido_id', 'estado', 'zona_id', 'ciudad_id', 'orden', 'medio', 'unidadnegocio', 'codigo_transac'], 'integer'],
			[['codigo', 'fecha_pedido', 'para_fecha', 'fecha_entrega', 'direccion', 'direccion2'], 'safe'],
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
		$query = Pedido::find();
		
		// add conditions that should always apply here
		
		$dataProvider = new ActiveDataProvider([
			'query' => $query,
			'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
		]);
		
		//$list = [];
		$user = Yii::$app->user->identity;
		$query->leftJoin('alcos_pertenece_unegocio pu', 'alcos_pedido.usuario_id = pu.usuario_id');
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
		
		$codCli = $this->usuario_id;
		if($this->usuario_id){
			$this->usuario_id = null;
			$usr = \backend\modules\user\models\User::findOne(['otros'=>$codCli]);
			if($usr){
				$this->usuario_id = $usr->idu;
			}
		}
		
		
		if($this->unidadnegocio){
			/*$sql="select pun.usuario_id uid from alcos_pertenece_unegocio pun where pun.unidad_negocio_id = :unid";
			$list = Yii::$app->db->createCommand($sql, [":unid"=>$this->unidadnegocio])->queryColumn();*/
			$query->andWhere(['pu.unidad_negocio_id'=>$this->unidadnegocio]);
		}
		//$query->andFilterWhere([ 'in', 'alcos_pedido.usuario_id', $list ]);
		
		// grid filtering conditions
		//print "<".$this->usuario_id.">";
		$query->andFilterWhere([
			//'id' => $this->id,
			//'pedido_id' => $this->pedido_id,
			//'fecha_pedido' => $this->fecha_pedido,
			//'para_fecha' => $this->para_fecha,
			'codigo_transac' => $this->codigo_transac,
			'estado' => $this->estado,
			'alcos_pedido.usuario_id' => $this->usuario_id,
			//'ciudad_id' => $this->ciudad_id,
		]);
		
		$query->andFilterWhere(['like', 'codigo', $this->codigo])
		->andFilterWhere(['like', 'direccion', $this->direccion])
		->andFilterWhere(['between', 'date(fecha_pedido)', $this->fini, $this->ffin])
		->andFilterWhere(['like', 'direccion2', $this->direccion2]);
		$this->usuario_id = $codCli;
		return $dataProvider;
	}
}
