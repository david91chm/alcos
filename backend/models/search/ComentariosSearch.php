<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Comentarios;

/**
 * ComentariosSearch represents the model behind the search form of `backend\models\Comentarios`.
 */
class ComentariosSearch extends Comentarios
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'user_idu', 'orden', 'comentarios_id', 'producto_id', 'medio'], 'integer'],
            [['pregunta', 'respuesta', 'fecharegistro', 'token', 'pushid'], 'safe'],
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
        $query = Comentarios::find();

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
            'fecharegistro' => $this->fecharegistro,
            'user_idu' => $this->user_idu,
            'orden' => $this->orden,
            'comentarios_id' => $this->comentarios_id,
            'producto_id' => $this->producto_id,
            'medio' => $this->medio,
        ]);

        $query->andFilterWhere(['like', 'pregunta', $this->pregunta])
            ->andFilterWhere(['like', 'respuesta', $this->respuesta])
            ->andFilterWhere(['like', 'token', $this->token])
            ->andFilterWhere(['like', 'pushid', $this->pushid]);

        return $dataProvider;
    }
}
