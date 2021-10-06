<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%carro}}".
 *
 * @property string $pedido_id Pedido
 * @property string $producto_id Producto
 * @property int $cantidad Cantidad
 * @property double $precio Precio
 * @property numeric $dsc
 * @property string $orden Orden
 *
 * @property Pedido $pedido
 * @property Producto $producto
 */
 

 
class Carro extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%carro}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['pedido_id', 'producto_id', 'cantidad'], 'required'],
            [['pedido_id', 'producto_id', 'cantidad', 'orden'], 'integer'],
            [['precio', 'dsc'], 'number'],
            [['pedido_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::className(), 'targetAttribute' => ['pedido_id' => 'id']],
            [['producto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Producto::className(), 'targetAttribute' => ['producto_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%carro}} ORDER BY orden ASC';
        return Carro::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%carro}} WHERE id = ' . $id;
        return Carro::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'pedido_id' => 'Pedido',
            'producto_id' => 'Producto',
            'cantidad' => 'Cantidad',
            'precio' => 'Precio',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPedido()
    {
        return $this->hasOne(Pedido::className(), ['id' => 'pedido_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducto()
    {
        return $this->hasOne(Producto::className(), ['id' => 'producto_id']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\CarroQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\CarroQuery(get_called_class());
    }
}
