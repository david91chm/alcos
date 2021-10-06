<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "dmch_tipolugar".
 *
 * @property string $idtl
 * @property string $tipolugar
 * @property string $descrip_l
 * @property string $orden
 *
 * @property DmchLugar[] $dmchLugars
 */
class Tipolugar extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'dmch_tipolugar';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['tipolugar'], 'required'],
            [['orden'], 'integer'],
            [['tipolugar'], 'string', 'max' => 70],
            [['descrip_l'], 'string', 'max' => 250],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM dmch_tipolugar ORDER BY orden ASC';
        return Tipolugar::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM dmch_tipolugar WHERE idtl = ' . $id;
        return Tipolugar::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idtl' => 'Idtl',
            'tipolugar' => 'Tipolugar',
            'descrip_l' => 'Descrip L',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDmchLugars()
    {
        return $this->hasMany(Lugar::className(), ['tipolugar_id' => 'idtl']);
    }

    /**
     * @inheritdoc
     * @return \app\models\query\TipolugarQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\models\query\TipolugarQuery(get_called_class());
    }
}
