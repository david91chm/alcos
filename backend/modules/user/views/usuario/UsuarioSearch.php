<?php

namespace backend\modules\user\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\user\models\User;
use backend\models\Unidadnegocio;

/**
 * UsuarioSearch represents the model behind the search form of `backend\modules\user\models\User`.
 */
class UsuarioSearch extends User
{
    /**
     * @inheritdoc
     */
    public $first_name;
    public function rules()
    {
        return [
            [['tipo_user', 'persona_id', 'status', 'unidadnegocio'], 'integer'],
            [['username', 'razon_social', 'otros', 'first_name'], 'safe'],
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
    public function search($params, $status = null){
        $query = User::find();
        $query->select('dmc_user.*, dmc_person.first_name');
        $query->leftJoin("dmc_person", "dmc_person.idp=dmc_user.persona_id");
        /*$user = Yii::$app->user->identity;
        $un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
        if($user->tipo_user!=1){
        	
        }*/
        // add conditions that should always apply here
        $user = Yii::$app->user->identity;
        $query->leftJoin('alcos_pertenece_unegocio pu', 'dmc_user.idu = pu.usuario_id');
        if($user->tipo_user!=1){
        	$listUn = Unidadnegocio::getUNList();
        	$idun =  array_column($listUn, 'id');
        	$query->andWhere(['in', 'pu.unidad_negocio_id', $idun]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        if($status)
        	$this->status = $status;
        // grid filtering conditions
        $query->andFilterWhere([
            'tipo_user' => $this->tipo_user,
        	'status' => $this->status,
        	'otros' => $this->otros
        	//'unidadnegocio'=>$this->unidadnegocio
        ]);
        $list = [];
        if($this->unidadnegocio){
        	/*$sql="select pun.usuario_id uid from alcos_pertenece_unegocio pun where pun.unidad_negocio_id = :unid";
        	$list = Yii::$app->db->createCommand($sql, [":unid"=>$this->unidadnegocio])->queryColumn();*/
        	$query->andWhere(['pu.unidad_negocio_id'=>$this->unidadnegocio]);
        }
        $query->andFilterWhere([ 'in', 'idu', $list ]);
        
        $query->andFilterWhere([
        	'or',
        	['like', 'first_name', trim($this->username)],
        	['like', 'razon_social', trim($this->username)],
        	['like', 'usernames', trim($this->username)],
        ]);
        
        return $dataProvider;
    }
}
