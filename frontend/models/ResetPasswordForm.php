<?php
namespace frontend\models;

use yii\base\Model;
use yii\base\InvalidParamException;
use common\models\User;

/**
 * Password reset form
 */
class ResetPasswordForm extends Model
{
	public $username;
    public $password;
    public $password2;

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
    public function __construct($token, $config = [])
    {
        if (empty($token) || !is_string($token)) {
            throw new InvalidParamException('El token de restablecimiento de contraseña no puede estar en blanco.');
        }
        //$this->_user = User::findByPasswordResetToken($token);
        $this->_user = \backend\modules\user\models\User::findByPasswordResetToken($token);
        $this->username = $this->_user->username;
		
        if (!$this->_user) {
            throw new InvalidParamException('Token de restablecimiento de contraseña incorrecta.');
        }
        parent::__construct($config);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['password', 'password2'], 'required'],
            [['password', 'password2'], 'string', 'min' => 6],
			[['password2'], 'compare', 'compareAttribute' => 'password', 'message' => 'Las contrasenas no coenciden'],
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword()
    {
        //$user = $this->_user;
    	$user = \backend\modules\user\models\User::findOne($this->_user->idu);
    	$user->scenario = "resetPassword";
		//$user->setPassword($this->password);
		$salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
		$salt = strtr($salt, array('+' => '.'));  
		$password_hash = crypt($this->password, '$2y$10$' .$salt);
		
		$user->auth_key = $salt;
		$user->status = 1;
		$user->contrasena1 = $this->password;
		$user->contrasena2 = $this->password;
        $user->removePasswordResetToken();
		$user->password = $password_hash;
		//$user->validate();
		//print_r($user->getErrors());
		//print "+++++++++++++++++++++";
		//print $user->status; exit();
        return $user->save(false);
    }
}
