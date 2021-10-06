<?php
namespace api\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $typeuser_id;
    public $user_id;
    public $providerId;
    //public $id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            //['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Este nombre de usuario ya ha sido usado.'],
            ['username', 'string', 'min' => 4, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Esta dirección de correo electrónico ya ha sido usado.'],

            ['password', 'required'],
            ['password', 'string', 'min' => 6, 'max'=>10],
			
			['user_id', 'required'],
			['user_id', 'string'],
			
			['providerId', 'string'],
			
			['typeuser_id', 'required'],
			['typeuser_id', 'integer']
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function signup($person){
		$errors=[];
        if (!$this->validate())
			$errors = array_merge($errors, $this->errors);
		$person->user_id = 1;
		if(!$person->validate())
			$errors = array_merge($errors, $person->errors);
		if(count($errors)>0)
            return $errors;
        //return $errors;
        
        $user = new User();
        //$user->username = $this->username;
        $user->email = $this->email;
        $user->user_id = $this->user_id;
        $user->providerId = $this->providerId;
        $user->typeuser_id = $this->typeuser_id;
        $user->status = 10;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();
		//$user->getUniqueAccessToken();
		/*if($user->isNewRecord) {
        }*/
		//$user->access_token = md5(Yii::$app->security->generateRandomString() . '_' . time());
		//$user->access_token = $user->getUniqueAccessToken();
		//print $user->access_token; exit();
		if($user->save()){
			$person->user_id = $user->id;
			$person->picture = $person->picture?$person->picture:Yii::$app->urlMedia->createAbsoluteUrl('/') . "user.png";
			$person->save();
			$this->sendEmail($user);
			return $user;			
			//exit();
		}

    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
