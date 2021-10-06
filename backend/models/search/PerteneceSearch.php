<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Pertenece;

/**
 * PerteneceSearch represents the model behind the search form of `backend\models\Pertenece`.
 */
class PerteneceSearch extends Pertenece
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['producto_id', 'sintomas_id', 'orden'], 'integer'],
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
        $query = Pertenece::find();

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
            'producto_id' => $this->producto_id,
            'sintomas_id' => $this->sintomas_id,
            'orden' => $this->orden,
        ]);

        return $dataProvider;
    }
}
