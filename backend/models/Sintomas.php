<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%sintomas}}".
 *
 * @property string $id
 * @property string $nombre_sintoma Síntoma
 * @property string $orden
 *
 * @property Pertenece[] $perteneces
 * @property Producto[] $productos
 */
class Sintomas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%sintomas}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['nombre_sintoma'], 'required'],
            [['orden'], 'integer'],
            [['nombre_sintoma'], 'string', 'max' => 200],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%sintomas}} ORDER BY orden ASC';
        return Sintomas::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%sintomas}} WHERE id = ' . $id;
        return Sintomas::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre_sintoma' => 'Síntoma',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerteneces()
    {
        return $this->hasMany(Pertenece::className(), ['sintomas_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductos()
    {
        return $this->hasMany(Producto::className(), ['id' => 'producto_id'])->viaTable('{{%pertenece}}', ['sintomas_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\SintomasQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\SintomasQuery(get_called_class());
    }
}
