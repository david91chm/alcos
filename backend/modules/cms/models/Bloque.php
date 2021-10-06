<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "vd_bloque".
 *
 * @property integer $idbq
 * @property string $titulo_bloque
 * @property string $descri_bloque
 * @property integer $fondo_bloque
 * @property integer $user_id
 */
class Bloque extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
		return 'dmc_bloque';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['titulo_bloque', 'content_bq', 'user_id'], 'required'],
            [['content_bq'], 'string'],
            [['titulo_bloque'], 'string', 'max' => 150],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'idbq' => Yii::t('app', 'Idbq'),
            'titulo_bloque' => Yii::t('app', 'Titulo'),
            'content_bq' => Yii::t('app', 'Contenido'),
            'type_cnt' => Yii::t('app', 'Tipo'),
            'user_id' => Yii::t('app', 'User ID'),
        ];
    }
	public function getBloques(){
		$sql="SELECT idbq, titulo_bloque, descri_bloque, up.file_name FROM vd_bloque bl INNER JOIN vd_uploads up ON bl.fondo_bloque=up.idup ORDER BY bl.idbq DESC";
		$datos=Yii::$app->db->createCommand($sql)->queryAll();
		return $datos;
	}
}