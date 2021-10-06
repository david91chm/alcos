<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_publicidad".
 *
 * @property int $id
 * @property int $plugin_id
 * @property string $titulo
 * @property string $imagen_path
 * @property string $descripcion
 * @property string $enlace
 * @property int $promocionId
 * @property int $orden
 *
 * @property Promocion $promocion
 */
class Banner extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
	public $imageFile;
    public static function tableName()
    {
        return 'alcos_banner';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['imagen_path', 'titulo','tipo'], 'required'],
            [['plugin_id', 'promocionId', 'orden'], 'integer'],
            [['titulo'], 'string', 'max' => 75],
            [['imagen_path'], 'string', 'max' => 150],
            [['descripcion'], 'string', 'max' => 200],
            [['enlace'], 'string', 'max' => 120],
            [['promocionId'], 'exist', 'skipOnError' => true, 'targetClass' => Promocion::className(), 'targetAttribute' => ['promocionId' => 'id']],
        	[['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpeg, jpg'],
        	[['imageFile'], 'imageupload']
        ];
    }
    
    public function imageupload($attr) {
    	;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'plugin_id' => 'Plugin ID',
            'titulo' => 'Titulo',
            'imagen_path' => 'Imagen Path',
            'descripcion' => 'Descripcion',
            'enlace' => 'Enlace',
            'promocionId' => 'Promocion ID',
            'orden' => 'Orden',
        ];
    }
    
    public function upload(){
    	if($this->imageFile){
    		//print_r($this->imageFile);
    		$this->imagen_path = date("Ymd_His") . '.' . $this->imageFile->extension;
    	}
    	else if($this->isNewRecord){
    		$this->validate();
    		$this->addError('imageFile', 'Seleccione una imagen');
    		//print 2;
    		return $this;
    	}
    	//$fileName = $this->imageFile->baseName;
    	//$this->archivo = uniqid() ."_".$fileName . '.' . $this->imageFile->extension;
    	
    	//print $this->label." ";
    	//print_r($this->imageFile);exit();
    	if ($this->save()) {
    		if($this->imageFile)
    			$this->imageFile->saveAs('media/banner/' . $this->imagen_path);
    		return true;
    	} else {
    		//print_r($this->getErrors());
    		return false;
    	}
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPromocion()
    {
        return $this->hasOne(Promocion::className(), ['id' => 'promocionId']);
    }
}
