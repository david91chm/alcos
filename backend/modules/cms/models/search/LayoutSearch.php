<?php

namespace backend\modules\cms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\cms\models\Layout;

/**
 * LayoutSearch represents the model behind the search form about `app\models\Layout`.
 */
class LayoutSearch extends Layout
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idly'], 'integer'],
            [['nom_layout', 'layout_file'], 'safe'],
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
        $query = Layout::find();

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
            'idly' => $this->idly,
        ]);

        $query->andFilterWhere(['like', 'LOWER(nom_layout)', strtolower($this->nom_layout)])
            ->andFilterWhere(['like', 'LOWER(layout_file)', strtolower($this->layout_file)]);

        return $dataProvider;
    }
}
