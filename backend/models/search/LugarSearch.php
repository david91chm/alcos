<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Lugar;

/**
 * LugarSearch represents the model behind the search form of `app\models\Lugar`.
 */
class LugarSearch extends Lugar
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idl', 'latitud', 'longitud', 'tipolugar_id', 'lugar_id'], 'integer'],
            [['nombre_l', 'coords'], 'safe'],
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
        $query = Lugar::find();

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
            'idl' => $this->idl,
            'latitud' => $this->latitud,
            'longitud' => $this->longitud,
            'tipolugar_id' => $this->tipolugar_id,
            'lugar_id' => $this->lugar_id,
        ]);

        $query->andFilterWhere(['like', 'nombre_l', $this->nombre_l])
            ->andFilterWhere(['like', 'coords', $this->coords]);

        return $dataProvider;
    }
}
