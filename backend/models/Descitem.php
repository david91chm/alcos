<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_descitem".
 *
 * @property int $id
 * @property int $producto_id
 * @property int $min
 * @property int $max
 * @property int $dscto
 * @property int $descuento_id
 */
class Descitem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alcos_descitem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['producto_id', 'min', 'max', 'dscto'], 'required'],
            [['producto_id', 'min', 'max', 'dscto', 'descuento_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'producto_id' => 'Producto ID',
            'min' => 'Min',
            'max' => 'Max',
            'dscto' => 'Dscto',
            'descuento_id' => 'Descuento ID',
        ];
    }
}
