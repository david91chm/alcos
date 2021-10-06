<?php

namespace backend\modules\cms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\cms\models\Page;

/**
 * PageSearch represents the model behind the search form about `app\models\Page`.
 */
class PageSearch extends Page
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idp'], 'integer'],
            [['titulo', 'contentpage', 'layout_pag', 'text_style', 'text_url', 'fecha_create'], 'safe'],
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
        $query = Page::find()->orderBy(['fecha_create' => SORT_DESC]);;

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
            'idp' => $this->idp,
            'fecha_create' => $this->fecha_create,
        ]);

        $query->andFilterWhere(['like', 'LOWER(titulo)', strtolower($this->titulo)])
            ->andFilterWhere(['like', 'contentpage', $this->contentpage])
            ->andFilterWhere(['like', 'layout_pag', $this->layout_pag])
            ->andFilterWhere(['like', 'LOWER(text_url)', strtolower($this->text_url)]);

        return $dataProvider;
    }
}
