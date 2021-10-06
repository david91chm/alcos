<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Productoprecio;

/**
 * ProductoprecioSearch represents the model behind the search form of `app\models\Productoprecio`.
 */
class ProductoprecioSearch extends Productoprecio
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'producto_id', 'type_user_idtp', 'tipo_moneda', 'orden'], 'integer'],
			[['precio'], 'double'],
            [['fecha_reg'], 'safe'],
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
        $query = Productoprecio::find();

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
            'producto_id' => $this->producto_id,
            'type_user_idtp' => $this->type_user_idtp,
            'precio' => $this->precio,
            'tipo_moneda' => $this->tipo_moneda,
            'fecha_reg' => $this->fecha_reg,
            'orden' => $this->orden,
        ]);

        return $dataProvider;
    }
}
