<?php

namespace frontend\models;

use yii\base\Model;
use yii\base\InvalidParamException;
//use common\models\User;
use Yii;

/**
 * Password reset form
 */
class ActivateUserForm extends Model {

    public $username;
    public $password;
    public $password2;
    public $phone;
    public $email;
    public $firstName;
    public $lastName;

    /**
     * @var \common\models\User
     */
    private $_user;

    /**
     * Creates a form model given a token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct($token = null, $config = []) {
        /* if (empty($token) || !is_string($token)) {
          throw new InvalidParamException('El token de activación de usuario no puede estar en blanco.');
          } */
        if (!empty($token) && is_string($token)) {
            $this->_user = \backend\modules\user\models\User::findByAcivateToken($token);
            $this->username = $this->_user->username;
            $this->firstName = $this->_user->persona->first_name;
            $this->lastName = $this->_user->persona->last_name;
            $this->email = $this->_user->persona->email;
            $this->phone = $this->_user->persona->phone;
        } elseif (isset(Yii::$app->session ['user_key'])) {
            $data = Yii::$app->session ['user_key'];
            $this->_user = \backend\modules\user\models\User::findOne(['otros' => $data ["clienteCode"], 'auth_key' => $data ["key_secret"]]);
            $this->username = $this->_user->username;
            $this->firstName = $this->_user->persona->first_name;
            $this->lastName = $this->_user->persona->last_name;
            $this->email = $this->_user->persona->email;
            $this->phone = $this->_user->persona->phone;
        }

        if (!$this->_user) {
            throw new InvalidParamException('Token de activacion de usuario es incorrecto.');
        }
        parent::__construct($config);
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['username', 'password', 'password2', 'email', 'firstName', 'lastName', 'phone'], 'required'],
            [['password', 'password2', 'username', 'phone', 'email', 'firstName', 'lastName'], 'trim'],
        	['username', 'match', 'pattern' => '/^[0-9a-zA-Z]+$/', 'message' => 'Sólo números y letras sin espacios'],
            //[['phone'], 'integer'],
        	['email', 'unique', 'targetClass' => 'backend\modules\user\models\Personas', 'when'=>function ($model) {
        		if ($model->_user->persona->email==$model->email) {
        			return false;
        		};
        		return true; // or other function for get current username
        	}],
            [['email'], 'email'],
            [['password', 'password2'], 'string', 'min' => 6],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Este nombre de usuario ya ha sido usado.', 'when'=>function ($model) {
            	if ($model->_user->username==$model->username) {
            		return false;
            	};
            	return true; // or other function for get current username
            }],
            [['password2'], 'compare', 'compareAttribute' => 'password', 'message' => 'Las contrasenas no coenciden'],
        ];
    }
	
	public function validUnique($attr){
		$this->_user = 0;
	}

    public function attributeLabels() {
        return [
            'username' => 'Usuario',
            'password' => 'Contraseña',
            'password2' => 'Repita la contraseña',
            'firstName' => 'Nombres',
            'lastName' => 'Apellidos',
            'email' => 'E-mail',
            'phone' => 'Teléfono'
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function ActivateUser() {
        $user = $this->_user;
        $user->scenario = "resetPassword";
        //$user->setPassword($this->password);
        $salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
        $salt = strtr($salt, array('+' => '.'));
        $password_hash = crypt($this->password, '$2y$10$' . $salt);

        $user->auth_key = $salt;
        $user->username = $this->username;
        $user->contrasena1 = $this->password;
        $user->contrasena2 = $this->password;
        $user->removePasswordResetToken();
        $user->password = $password_hash;
        $user->status = 1;

        $psn = \backend\modules\user\models\Personas::findOne($user->persona_id);
        if ($psn) {
            $psn->first_name = $this->firstName;
            $psn->last_name = $this->lastName;
            $psn->email = $this->email;
            $psn->phone = $this->phone;
            $psn->save();
			//print_r($psn->getErrors()); exit();
        }
        //$user->save();
        //$user->validate();
        if ($user->save()) {
            if (isset(Yii::$app->session ['user_key'])) {
                Yii::$app->session ['user_key'] = null;
            }
            return $user;
        }
        //print_r($user->getErrors());
    }

}
