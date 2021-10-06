<?php

namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Bloque;

/**
 * BloqueSearch represents the model behind the search form about `app\models\Bloque`.
 */
class BloqueSearch extends Bloque
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idbq', 'user_id'], 'integer'],
            [['titulo_bloque', 'content_bq'], 'safe'],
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
        $query = Bloque::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'idbq' => $this->idbq,
            'user_id' => $this->user_id,
        ]);

        $query->andFilterWhere(['like', 'LOWER(titulo_bloque)', strtolower($this->titulo_bloque)])
            ->andFilterWhere(['like', 'LOWER(content_bq)', strtolower($this->content_bq)]);

        return $dataProvider;
    }
}
