<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Unidadnegocio;

/**
 * UnidadnegocioSearch represents the model behind the search form of `backend\models\Unidadnegocio`.
 */
class UnidadnegocioSearch extends Unidadnegocio
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'lugar_id', 'orden'], 'integer'],
            [['codigo', 'unidadnegocio'], 'safe'],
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
        $query = Unidadnegocio::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['orden' => SORT_ASC]]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'lugar_id' => $this->lugar_id,
            'orden' => $this->orden,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'unidadnegocio', $this->unidadnegocio]);

        return $dataProvider;
    }
}
