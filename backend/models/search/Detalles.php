<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Detalles as DetallesModel;

/**
 * Detalles represents the model behind the search form of `backend\models\Detalles`.
 */
class Detalles extends DetallesModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'claseId', 'estado', 'puntos', 'cantidad', 'lineaId', 'bitbolId', 'productosId', 'promocionId'], 'integer'],
            [['codigo', 'nombre', 'nombreWeb', 'docPdf', 'precio'], 'safe'],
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
        $query = DetallesModel::find();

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
            'claseId' => $this->claseId,
            'estado' => $this->estado,
            'puntos' => $this->puntos,
            'cantidad' => $this->cantidad,
            'lineaId' => $this->lineaId,
            'bitbolId' => $this->bitbolId,
            'productosId' => $this->productosId,
            'promocionId' => $this->promocionId,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'nombreWeb', $this->nombreWeb])
            ->andFilterWhere(['like', 'docPdf', $this->docPdf])
            ->andFilterWhere(['like', 'precio', $this->precio]);

        return $dataProvider;
    }
}
