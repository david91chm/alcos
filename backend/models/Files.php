<?php

namespace backend\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "ins_files".
 *
 * @property int $id
 * @property string $fileName
 * @property string|null $fileLabel
 * @property string|null $fileUrl
 * @property int $typeFile
 */
class Files extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
	public $imageFile;
    public static function tableName(){
        return 'alcos_zfiles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fileName', 'typeFile', 'category'], 'required'],
            [['publicar'], 'integer'],
            [['fileName'], 'string', 'max' => 50],
        	[['typeFile'], 'string', 'max' => 30],
            [['fileLabel'], 'string', 'max' => 100],
            [['fileUrl'], 'string', 'max' => 200],
        	[['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
        	'category' => 'Categoría',
            'fileName' => 'Archivo',
            'fileLabel' => 'Nombre de archivo',
            'fileUrl' => 'Enlace de archivo',
            'typeFile' => 'Tipo de archivo',
        	'Publicar'
        ];
    }
    
    public function upload1(){
    	//$file = UploadedFile::getInstancesByName('fileName');
    	$file = UploadedFile::getInstance($this, 'file');
    	print '<pre>';
    	print_r($file);
    	$this->file = $file[0];
    	if($this->file){
    		$this->fileLabel = $this->fileLabel?$this->fileLabel:$this->file->baseName;
    		$this->typeFile = $this->file->type;
    		$this->fileName = $this->file->extension."_".time().".".$this->file->extension;
    		$this->fileUrl = Yii::$app->urlMedia->createAbsoluteUrl('')."products/".$this->fileName;
    		//print_r($this->file->type);
    		//print_r($this->file);
    		//$file->extension;
    		//$this->validate();
    		//return false;
    	}
    	if ($this->save()) {
    		$this->file->saveAs(Yii::getAlias('@media').'/products/' . $this->fileName);
    		return $this;
    	} else {
    		//print_r($this->getErrors());
    		return $this;
    	}
    }
    
    public function getCategories($pos = null) {
    	$list = ['Vademecum', 'Catálogo'];
    	if(isset($list[$pos]))
    		return $list[$pos];
    	return $list;
    }
    
    public function upload(){
    	if($this->imageFile){
    		/*print '<pre>';
    		print_r($this->imageFile); exit();*/
    		$this->fileLabel = $this->fileLabel?$this->fileLabel:$this->imageFile->baseName;
    		$this->typeFile = $this->imageFile->type;
    		$this->fileName = $this->imageFile->extension."_".time().".".$this->imageFile->extension;
    		$this->fileUrl = Yii::$app->urlManagerBackend->createAbsoluteUrl('')."media/files/".$this->fileName;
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
    			$this->imageFile->saveAs('media/files/' . $this->fileName);
    			return true;
    	} else {
    		//print_r($this->getErrors());
    		return false;
    	}
    }
}
