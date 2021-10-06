<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "{{%atributos}}".
 *
 * @property string $id
 * @property string $titulo Título
 * @property string $atributo_id Attributo
 * @property string $orden Orden
 *
 * @property Atributos $atributo
 * @property Atributos[] $atributos
 * @property Tiene[] $tienes
 */
class Atributos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return '{{%atributos}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['titulo'], 'required'],
            [['atributo_id', 'orden'], 'integer'],
            [['titulo'], 'string', 'max' => 45],
            [['atributo_id'], 'exist', 'skipOnError' => true, 'targetClass' => Atributos::className(), 'targetAttribute' => ['atributo_id' => 'id']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM {{%atributos}} ORDER BY orden ASC';
        return Atributos::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM {{%atributos}} WHERE id = ' . $id;
        return Atributos::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Título',
            'atributo_id' => 'Attributo',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAtributo()
    {
        return $this->hasOne(Atributos::className(), ['id' => 'atributo_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAtributos()
    {
        return $this->hasMany(Atributos::className(), ['atributo_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTienes()
    {
        return $this->hasMany(Tiene::className(), ['propiedades_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \backend\models\query\AtributosQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\AtributosQuery(get_called_class());
    }
}
