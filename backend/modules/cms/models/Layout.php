<?php

namespace backend\modules\cms\models;

use Yii;

/**
 * This is the model class for table "vd_layout".
 *
 * @property integer $idly
 * @property string $nom_layout
 * @property string $layout_file
 * @property string $atributos
 */
class Layout extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
		return 'dmch_layout';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['nom_layout', 'layout_file'], 'required'],
            [['nom_layout'], 'string', 'max' => 150],
            [['layout_file'], 'string', 'max' => 50],
			[['layout_file', 'nom_layout'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels(){
        return [
            'idly' => Yii::t('app', 'Idly'),
            'nom_layout' => Yii::t('app', 'Nombre Layout'),
            'layout_file' => Yii::t('app', 'Layout File'),
        ];
    }
	public function loadLayout($ruta){
	   $filePhp=array();
	   if (is_dir($ruta)) {
		  if ($dh = opendir($ruta)) {
			 while (($file = readdir($dh)) !== false) {
				if ($file!="." && $file!=".."){
					$layout=substr($file, 0, -4);
					$filePhp[$layout]=$layout;
				}
			 }
		  closedir($dh);
		  }
		  return $filePhp;
	   }else
		  echo "<br>No es ruta valida";
	}
}