<?php
namespace backend\modules\user\models;

use Yii;

/**
 * This is the model class for table "{{%tiene_permiso}}".
 *
 * @property string $id
 * @property string $tipouser_id
 * @property string $proceso_id
 * @property int $orden
 *
 * @property Typeuser $tipouser
 * @property Procesos $proceso
 */
class TienePermiso extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName(){
		return 'dmc_tiene_permiso';
	}
	/**
	 * {@inheritdoc}
	 */
	public function rules(){
		return [
            [['tipouser_id', 'proceso_id'], 'required'],
            [['tipouser_id', 'proceso_id', 'orden'], 'integer'],
            [['tipouser_id'], 'exist', 'skipOnError' => true, 'targetClass' => Typeuser::className(), 'targetAttribute' => ['tipouser_id' => 'id']],
            [['proceso_id'], 'exist', 'skipOnError' => true, 'targetClass' => Procesos::className(), 'targetAttribute' => ['proceso_id' => 'id']],
        ];
	}

	/**
	 * {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
            'id' => 'ID',
            'tipouser_id' => 'Tipouser ID',
            'proceso_id' => 'Proceso ID',
            'orden' => 'Orden',
		];
	}
	/**
	 * @return \yii\db\ActiveQuery
	*/
	public function getTipouser(){
		return $this->hasOne(Typeuser::className(), ['id' => 'tipouser_id']);
	}
	/**
	 * @return \yii\db\ActiveQuery
	*/
	public function getProceso(){
		return $this->hasOne(Procesos::className(), ['id' => 'proceso_id']);
	}
	public static function deleteGroup($ids_array){
		foreach($ids_array as $v){
			$sql="DELETE FROM {{%tiene_permiso}} WHERE id =:id";
			$del=Yii::$app->db->createCommand($sql);
			$del->bindParam(":id", $v);
			$delete=$del->execute();
		}
        return 1;
	}
}
