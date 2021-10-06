<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Producto;

/**
 * ProductoSearch represents the model behind the search form of `backend\models\Producto`.
 */
class ProductoSearch extends Producto
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'receta', 'clase_id', 'subclase_id', 'orden', 'muestra', 'nuevo', 'publicar'], 'integer'],
            [['codigo', 'nombre', 'nombre_web'], 'safe'],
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
        $query = Producto::find();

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
            'receta' => $this->receta,
            'nuevo' => $this->nuevo,
            'clase_id' => $this->clase_id,
            'subclase_id' => $this->subclase_id,
            'orden' => $this->orden,
            'muestra' => $this->muestra,
            'publicar' => $this->publicar,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'nombre_web', $this->nombre_web]);

        return $dataProvider;
    }
    public function searchWeb($params, $text=null){
        $query = Producto::find();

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
            'receta' => $this->receta,
            'nuevo' => $this->nuevo,
            'clase_id' => $this->clase_id,
            'subclase_id' => $this->subclase_id,
            'muestra' => $this->muestra,
            'publicar' => $this->publicar,
        ]);
		//print $text."10000000000";
        $query->andFilterWhere(['like', 'codigo', $text])
            ->orFilterWhere(['like', 'nombre', $text])
            ->orFilterWhere(['like', 'nombre_web', $text]);

        return $dataProvider;
    }
}
