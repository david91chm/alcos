<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%muestras}}".
 *
 * @property string $id
 * @property string $producto_id Producto
 * @property string $type_user_idtp Tipo de usuario
 * @property string $orden Orden
 */
class Muestras extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%muestras}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['producto_id', 'type_user_idtp'], 'required'],
            [['producto_id', 'type_user_idtp', 'orden'], 'integer'],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%muestras}} ORDER BY orden ASC';
        return Muestras::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%muestras}} WHERE id = ' . $id;
        return Muestras::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'producto_id' => 'Producto',
            'type_user_idtp' => 'Tipo de usuario',
            'orden' => 'Orden',
        ];
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\MuestrasQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\MuestrasQuery(get_called_class());
    }
}
