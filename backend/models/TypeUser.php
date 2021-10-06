<?php

namespace app\models;

use backend\models\User;
use Yii;

/**
 * This is the model class for table "dmc_type_user".
 *
 * @property int $idtp
 * @property string $name_tipo_user
 * @property string $description
 * @property int $type_access
 * @property string $access_default
 *
 * @property DmcUser[] $dmcUsers
 */
class TypeUser extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName(){
        return 'dmc_type_user';
    }

    /**
     * @inheritdoc
     */
    public function rules(){
        return [
            [['name_tipo_user', 'type_access'], 'required'],
            [['description', 'access_default'], 'string'],
            [['type_access'], 'integer'],
            [['name_tipo_user'], 'string', 'max' => 100],
            [['name_tipo_user'], 'unique'],
        ];
    }

    public function findpdf() {
        $sql = 'SELECT * FROM dmc_type_user ORDER BY orden ASC';
        return TypeUser::findBySql($sql)->all();
    }
	
    public function findpdfid($id) {
        $sql = 'SELECT * FROM dmc_type_user WHERE idtp = ' . $id;
        return TypeUser::findBySql($sql)->all();
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'idtp' => 'Idtp',
            'name_tipo_user' => 'Name Tipo User',
            'description' => 'Description',
            'type_access' => 'Type Access',
            'access_default' => 'Access Default',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDmcUsers()
    {
        return $this->hasMany(User::className(), ['tipo_user' => 'idtp']);
    }

    /**
     * @inheritdoc
     */
    /*public static function find()
    {
        return new \app\models\query\TypeUserQuery(get_called_class());
    }*/
}
