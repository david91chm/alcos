<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Promocion;

/**
 * PromocionSearch represents the model behind the search form of `backend\models\Promocion`.
 */
class PromocionSearch extends Promocion
{
    /**
     * @inheritdoc
     */
	public $unidadNegocioId;
    public function rules()
    {
        return [
            [['id', 'estado', 'tipoCondicion', 'aplicativo', 'tipoValor', 'valorMin', 'valorMax', 'tipoPremio', 'ptjDnto', 'productoRegalo', 'cantidad', 'orden', 'unidadNegocioId'], 'integer'],
            [['titulo', 'descripcion', 'fIni', 'fFin', 'productosPromo', 'nombreProducto', 'banner', 'productoSeleccionados'], 'safe'],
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
        $query = Promocion::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['orden' => SORT_ASC, 'estado'=>SORT_DESC, 'fFin'=>SORT_DESC]]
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
            'estado' => $this->estado,
            'fIni' => $this->fIni,
            'fFin' => $this->fFin,
            'tipoCondicion' => $this->tipoCondicion,
            'aplicativo' => $this->aplicativo,
            'tipoValor' => $this->tipoValor,
            'valorMin' => $this->valorMin,
            'valorMax' => $this->valorMax,
            'tipoPremio' => $this->tipoPremio,
            'ptjDnto' => $this->ptjDnto,
            'productoRegalo' => $this->productoRegalo,
            'cantidad' => $this->cantidad,
            'orden' => $this->orden,
            'unidadNegocioId' => $this->unidadNegocioId,
        ]);

        $query->andFilterWhere(['like', 'titulo', $this->titulo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'productosPromo', $this->productosPromo])
            ->andFilterWhere(['like', 'nombreProducto', $this->nombreProducto])
            ->andFilterWhere(['like', 'banner', $this->banner])
            ->andFilterWhere(['like', 'productoSeleccionados', $this->productoSeleccionados]);

        return $dataProvider;
    }
}
