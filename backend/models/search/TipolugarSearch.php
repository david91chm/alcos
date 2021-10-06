<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Tipolugar;

/**
 * TipolugarSearch represents the model behind the search form of `app\models\Tipolugar`.
 */
class TipolugarSearch extends Tipolugar
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idtl', 'orden'], 'integer'],
            [['tipolugar', 'descrip_l'], 'safe'],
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
        $query = Tipolugar::find();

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
            'idtl' => $this->idtl,
            'orden' => $this->orden,
        ]);

        $query->andFilterWhere(['like', 'tipolugar', $this->tipolugar])
            ->andFilterWhere(['like', 'descrip_l', $this->descrip_l]);

        return $dataProvider;
    }
}
