<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_correos".
 *
 * @property string $id
 * @property string $emisor
 * @property string $receptor
 * @property string $contenido
 * @property string $orden
 * @property string $fecha
 * @property string $idemisor
 *
 * @property DmcUser $emisor0
 */
class Correos extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'alcos_correos';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['contenido'], 'string'],
            [['orden', 'idemisor'], 'integer'],
            [['fecha'], 'safe'],
            [['emisor', 'receptor'], 'string', 'max' => 255],
        //    [['idemisor'], 'exist', 'skipOnError' => true, 'targetClass' => DmcUser::className(), 'targetAttribute' => ['idemisor' => 'idu']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_correos ORDER BY orden ASC';
        return Correos::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_correos WHERE id = ' . $id;
        return Correos::findBySql($sql)->all();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'emisor' => 'Emisor',
            'receptor' => 'Receptor',
            'contenido' => 'Contenido',
            'orden' => 'Orden',
            'fecha' => 'Fecha',
            'idemisor' => 'Idemisor',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmisor0()
    {
        return $this->hasOne(User::className(), ['idu' => 'idemisor']);
    }

    /**
     * @inheritdoc
     */
    public static function find()
    {
        return new \backend\models\query\CorreosQuery(get_called_class());
    }
}
