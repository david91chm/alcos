<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_especialidad".
 *
 * @property string $id
 * @property string $codigo Código
 * @property string $especialidad Nombre de Especialidad
 * @property string $descripcion Descripcion
 * @property string $orden
 *
 * @property PertenceEspecialidad[] $pertenceEspecialidads
 */
class Especialidad extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'alcos_especialidad';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['especialidad'], 'required'],
            [['descripcion'], 'string'],
            [['orden', 'codigo'], 'integer'],
            //[['codigo'], 'string', 'max' => 45],
            [['especialidad'], 'string', 'max' => 100],
            [['especialidad'], 'unique'],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_especialidad ORDER BY orden ASC';
        return Especialidad::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_especialidad WHERE id = ' . $id;
        return Especialidad::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'codigo' => 'Codigo',
            'especialidad' => 'Especialidad',
            'descripcion' => 'Descripcion',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    /*public function getPertenceEspecialidads(){
        return $this->hasMany(PertenceEspecialidad::className(), ['especialidad_id' => 'id']);
    }*/

    /**
     * @inheritdoc
     */
    public static function find()
    {
        return new \backend\models\query\EspecialidadQuery(get_called_class());
    }
}
