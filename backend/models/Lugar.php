<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "dmch_lugar".
 *
 * @property string $idl
 * @property string $nombre_l
 * @property int $latitud
 * @property int $longitud
 * @property string $coords
 * @property string $tipolugar_id
 * @property string $lugar_id
 *
 * @property DmchTipolugar $tipolugar
 */
class Lugar extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'dmch_lugar';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['nombre_l', 'tipolugar_id'], 'required'],
            [['latitud', 'longitud', 'tipolugar_id', 'lugar_id'], 'integer'],
            [['coords'], 'string'],
            [['nombre_l'], 'string', 'max' => 70],
            [['tipolugar_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tipolugar::className(), 'targetAttribute' => ['tipolugar_id' => 'idtl']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM dmch_lugar ORDER BY orden ASC';
        return Lugar::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM dmch_lugar WHERE idl = ' . $id;
        return Lugar::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idl' => 'Idl',
            'nombre_l' => 'Nombre L',
            'latitud' => 'Latitud',
            'longitud' => 'Longitud',
            'coords' => 'Coords',
            'tipolugar_id' => 'Tipolugar ID',
            'lugar_id' => 'Lugar ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipolugar()
    {
        return $this->hasOne(Tipolugar::className(), ['idtl' => 'tipolugar_id']);
    }

    /**
     * @inheritdoc
     */
    public static function find()
    {
        return new \backend\models\query\LugarQuery(get_called_class());
    }
}
