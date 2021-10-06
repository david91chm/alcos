<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%tiene}}".
 *
 * @property string $producto_id Producto
 * @property string $propiedades_id Propiedad
 * @property string $descripcion Descripcion
 * @property string $orden Orden
 *
 * @property Producto $producto
 * @property Atributos $propiedades
 */
class Tiene extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%tiene}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['producto_id', 'propiedades_id'], 'required'],
            [['producto_id', 'propiedades_id', 'orden'], 'integer'],
            [['descripcion'], 'string'],
            [['producto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Producto::className(), 'targetAttribute' => ['producto_id' => 'id']],
            [['propiedades_id'], 'exist', 'skipOnError' => true, 'targetClass' => Atributos::className(), 'targetAttribute' => ['propiedades_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%tiene}} ORDER BY orden ASC';
        return Tiene::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%tiene}} WHERE id = ' . $id;
        return Tiene::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'producto_id' => 'Producto',
            'propiedades_id' => 'Propiedad',
            'descripcion' => 'Descripcion',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducto()
    {
        return $this->hasOne(Producto::className(), ['id' => 'producto_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPropiedades()
    {
        return $this->hasOne(Atributos::className(), ['id' => 'propiedades_id']);
    }

    /**
     * @inheritdoc
     * @ return TieneQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\TieneQuery(get_called_class());
    }
}
