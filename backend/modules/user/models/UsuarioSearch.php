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
	public $first_name, $unidadnegocio;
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
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $user = Yii::$app->user->identity;
        //$query->leftJoin('alcos_pertenece_unegocio pu', 'dmc_user.idu = pu.usuario_ids');
        //print $user->tipo_user;
        $listUn1 = [];
        if($user->tipo_user!=1){
        	$listUn = Unidadnegocio::getUNList();
        	//$listUn = [];
        	$idun =  array_column($listUn, 'id');
        	$listUn1 = Unidadnegocio::getInUserUn($idun);
        	$query->andWhere(['in', 'dmc_user.idu', $listUn1]);
        	//print count($listUn1)."***************";
        }
        
        //print $this->unidadnegocio." ---------";
        if($this->unidadnegocio){
        	$listUn = Unidadnegocio::getInUserUn($this->unidadnegocio);
        	$query->andWhere(['in', 'dmc_user.idu', $listUn]);
        }
        
        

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
        //$list = [];
        //$query->andFilterWhere([ 'in', 'idu', $list ]);
        
        $query->andFilterWhere([
        	'or',
        	['like', 'first_name', trim($this->username)],
        	['like', 'razon_social', trim($this->username)],
        	['like', 'username', trim($this->username)],
        ]);
        
        return $dataProvider;
    }
}
