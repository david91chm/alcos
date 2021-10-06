<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%archivos}}".
 *
 * @property string $id
 * @property string $archivo Archivo
 * @property string $producto_id Producto
 * @property int $tipo Tipo
 * @property string $orden Orden
 *
 * @property Producto $producto
 */
class Archivos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%archivos}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['producto_id', 'archivo'], 'required'],
            [['producto_id', 'tipo', 'orden'], 'integer'],
            [['archivo'], 'string', 'max' => 45],
            [['producto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Producto::className(), 'targetAttribute' => ['producto_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%archivos}} ORDER BY orden ASC';
        return Archivos::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%archivos}} WHERE id = ' . $id;
        return Archivos::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'archivo' => 'Archivo',
            'producto_id' => 'Producto',
            'tipo' => 'Tipo',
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
     * @inheritdoc
     * @ return ArchivosQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\ArchivosQuery(get_called_class());
    }
}
