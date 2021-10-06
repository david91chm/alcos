<?php

namespace backend\modules\cms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\cms\models\Menu;

/**
 * MenuSearch represents the model behind the search form of `app\models\Menu`.
 */
class MenuSearch extends Menu
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idmn', 'orden', 'menu_id', 'visible', 'tipo_url'], 'integer'],
            [['titulo', 'url_dir', 'target', 'menu_id'], 'safe'],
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
    public function search($params){
        $query = Menu::find()->orderBy(['orden'=>SORT_ASC, 'idmn'=>SORT_DESC]);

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
            'idmn' => $this->idmn,
            'orden' => $this->orden,
            'tipo_url' => $this->tipo_url,
            'visible' => $this->visible,
            //'text_url' => $this->text_url,
        ]);

        $query->andFilterWhere(['like', 'titulo', $this->titulo])
            ->andFilterWhere(['like', 'url_dir', $this->url_dir])
            ->andFilterWhere(['like', 'target', $this->target])
            //->andFilterWhere(['is', 'menu_id', null]);
            ->andWhere('menu_id IS NULL');

        return $dataProvider;
    }
	public function submenu($params, $id){
        $query = Menu::find()->orderBy(['orden'=>SORT_ASC, 'idmn'=>SORT_DESC]);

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
            'idmn' => $this->idmn,
            'orden' => $this->orden,
            'tipo_url' => $this->tipo_url,
            'visible' => $this->visible,
            'menu_id' => $id,
        ]);

        $query->andFilterWhere(['like', 'LOWER(titulo)', strtolower($this->titulo)])
            ->andFilterWhere(['like', 'LOWER(url_dir)', strtolower($this->url_dir)])
            ->andFilterWhere(['like', 'target', $this->target]);

        return $dataProvider;
    }
}
