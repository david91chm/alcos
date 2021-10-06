<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_sesiones".
 *
 * @property string $id
 * @property string $orden
 * @property string $iduser
 * @property string $horainicio
 * @property string $horacierre
 *
 * @property DmcUser $user
 */
class Sesiones extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'alcos_sesiones';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
			[['horainicio','iduser'],'required'],
            [['orden', 'iduser'], 'integer'],
            [['horainicio', 'horacierre'], 'safe'],
      //      [['iduser'], 'exist', 'skipOnError' => true, 'targetClass' => DmcUser::className(), 'targetAttribute' => ['iduser' => 'idu']],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM alcos_sesiones ORDER BY orden ASC';
        return Sesiones::findBySql($sql)->all();
    }

    public function findpdfid($id) {
        $sql = 'SELECT * FROM alcos_sesiones WHERE id = ' . $id;
        return Sesiones::findBySql($sql)->all();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'orden' => 'Orden',
            'iduser' => 'Usuario',
            'horainicio' => 'Hora Inicio',
            'horacierre' => 'Hora Cierre',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
    	return $this->hasOne(\backend\modules\user\models\User::className(), ['idu' => 'iduser']);
    }

    /**
     * @inheritdoc
     * \app\models\query\SesionesQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\models\query\SesionesQuery(get_called_class());
    }
}
