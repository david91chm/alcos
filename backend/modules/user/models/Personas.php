<?php

namespace backend\modules\user\models;

use Yii;

/**
 * This is the model class for table "dmc_person".
 *
 * @property int $idp
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $phone_mobile
 * @property int $phone
 * @property string $picture
 * @property string $doc_id
 * @property string $address
 * @property string $city
 * @property string $sexo
 * @property string $birth_date
 * @property string $nationality
 * @property string $orden
 *
 * @property DmcOtherAttr[] $dmcOtherAttrs
 * @property DmcUser[] $dmcUsers
 */
class Personas extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'dmc_person';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            //[['first_name', 'last_name', 'email'], 'required', 'on'=>'loadusers'],
			[['medio', 'first_name'], 'required', 'on'=>'loadusers'],
        	[['first_name', 'last_name', 'email'], 'required', 'on'=>'register'],
            [['first_name', 'last_name'], 'safe', 'on' => 'loadusers'],
            //[['email'], 'required', 'on' => 'updateuser'],
            [['email'], 'safe', 'on'=>'updateuser'],
            [['orden', 'medio'], 'integer'],
            [['latitud', 'longitud'], 'number'],
        	[['birth_date', 'status', 'first_name', 'last_name', 'razon_social', 'phone_of', 'phone', 'address'], 'safe'],
            [['first_name', 'last_name', 'email', 'razon_social'], 'string', 'max' => 150, 'on'=>'register'],
            [['email'], 'string', 'max' => 100],
            [['phone_mobile', 'doc_id'], 'string', 'max' => 45],
            [['picture', 'address'], 'string', 'max' => 250],
            [['city', 'nationality', 'phone', 'phone_of'], 'string', 'max' => 50],
            [['sexo'], 'string', 'max' => 1],
            [['email'], 'email'],
            [['email', 'picture'], 'unique'],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM dmc_person ORDER BY orden ASC';
        return Personas::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM dmc_person WHERE idp = ' . $id;
        return Personas::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idp' => Yii::t('app', 'Idp'),
            'first_name' => Yii::t('app', 'Nombres'),
            'last_name' => Yii::t('app', 'Apellidos'),
            'email' => Yii::t('app', 'Email'),
            'phone_mobile' => Yii::t('app', 'Celular'),
            'phone' => Yii::t('app', 'Teléfono'),
            'phone_of' => Yii::t('app', 'Telf. Oficina'),
            'picture' => Yii::t('app', 'Foto'),
            'doc_id' => Yii::t('app', 'NIT/CI'),
            'address' => Yii::t('app', 'Dirección'),
            'city' => Yii::t('app', 'Ciudad'),
            'sexo' => Yii::t('app', 'Sexo'),
            'birth_date' => Yii::t('app', 'Birth Date'),
            'nationality' => Yii::t('app', 'Nationality'),
            'orden' => 'Orden',
            'latitud' => 'Latitud',
            'longitud' => 'Longitud',
        	'razon_social'=>'Razon social'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    /*public function getOtherAttrs(){
        return $this->hasMany(OtherAttr::className(), ['person_other_attr_id' => 'idp']);
    }*/

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsers(){
        return $this->hasMany(User::className(), ['persona_id' => 'idp']);
    }

    /**
     * @inheritdoc
    */
    public static function find(){
        return new PersonasQuery(get_called_class());
    }
	public function unsetAttributes(){
		$attributes=$this->getAttributes();
		$count=0;
		foreach($attributes as $attr=>$d){
			if($count==0)
				$this->$attr=null;
			else
				$this->$attr="";
			$count++;
				
		}
		return $this;
	}
	public function getEspecialidades($idp){
		$sql="SELECT e.especialidad, e.codigo, e.descripcion FROM alcos_pertence_especialidad pe INNER JOIN alcos_especialidad e ON e.id=pe.especialidad_id WHERE pe.persona_id = :idp";
		$d=Yii::$app->db->createCommand($sql);
		$d->bindParam(":idp", $idp);
		$list=$d->queryAll();
		$array = array_column($list, 'especialidad');
		$text = implode(",", $array);
		return $text;
	}
}