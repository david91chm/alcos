<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ReportesAdversas;

/**
 * ReportesAdversasSearch represents the model behind the search form of `app\models\ReportesAdversas`.
 */
class ReportesAdversasSearch extends ReportesAdversasSearch
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['idra', 'genero', 'telefono', 'departamento', 'fuente', 'producto_id', 'fuma', 'bebe'], 'integer'],
            [['nombres', 'apellidos', 'descripcion', 'dosis_uti', 'fecha_reaccion_ad', 'fecha_ini_tr', 'fecha_fin_tr', 'otras_enf'], 'safe'],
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
        $query = ReportesAdversas::find();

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
            'idra' => $this->idra,
            'genero' => $this->genero,
            'telefono' => $this->telefono,
            'departamento' => $this->departamento,
            'fuente' => $this->fuente,
            'fecha_reaccion_ad' => $this->fecha_reaccion_ad,
            'producto_id' => $this->producto_id,
            'fecha_ini_tr' => $this->fecha_ini_tr,
            'fecha_fin_tr' => $this->fecha_fin_tr,
            'fuma' => $this->fuma,
            'bebe' => $this->bebe,
        ]);

        $query->andFilterWhere(['like', 'nombres', $this->nombres])
            ->andFilterWhere(['like', 'apellidos', $this->apellidos])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'dosis_uti', $this->dosis_uti])
            ->andFilterWhere(['like', 'otras_enf', $this->otras_enf]);

        return $dataProvider;
    }
}
