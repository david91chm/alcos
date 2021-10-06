<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%pertenece}}".
 *
 * @property string $producto_id Producto
 * @property string $sintomas_id Sintoma
 * @property string $orden Orden
 *
 * @property Producto $producto
 * @property Sintomas $sintomas
 */
class Pertenece extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%pertenece}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['producto_id', 'sintomas_id'], 'required'],
            [['producto_id', 'sintomas_id', 'orden'], 'integer'],
            //[['producto_id', 'sintomas_id'], 'unique', 'targetAttribute' => ['producto_id', 'sintomas_id']],
            [['producto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Producto::className(), 'targetAttribute' => ['producto_id' => 'id']],
            [['sintomas_id'], 'exist', 'skipOnError' => true, 'targetClass' => Sintomas::className(), 'targetAttribute' => ['sintomas_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%pertenece}} ORDER BY orden ASC';
        return Pertenece::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%pertenece}} WHERE producto_id = ' . $id;
        return Pertenece::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'producto_id' => 'Producto',
            'sintomas_id' => 'Sintoma',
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
    public function getSintomas()
    {
        return $this->hasOne(Sintomas::className(), ['id' => 'sintomas_id']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\PerteneceQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\PerteneceQuery(get_called_class());
    }
}
