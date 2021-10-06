<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Password reset request form
 */
class PasswordResetRequestForm extends Model
{
    public $email;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            /*['email', 'exist',
                //'targetClass' => '\common\models\User',
                'targetClass' => 'backend\modules\user\models\Person',
                //'filter' => ['status' => User::STATUS_ACTIVE],
                'filter' => ['status' => 1],
                //'filter' => ['email' => $this->email],
                'message' => 'There is no user with this email address.'
            ],*/
            ['email', 'existe', 'message' => 'No hay ningún usuario con esta dirección de correo electrónico.'],
        ];
    }
	public function existe($attr){
		/*$person = \backend\modules\user\models\Personas::findOne([
            'email' => $this->email,
        ]);*/
		$person = \backend\modules\user\models\User::find()
			->leftJoin('dmc_person', 'dmc_user.persona_id = dmc_person.idp')
			->where(['dmc_user.username' => $this->email])
			->orWhere(['dmc_person.email' => $this->email])
			->andWhere(['in', 'dmc_user.status', [1, 2]])
			->one();
		//print_r($person->attributes);
		if(!$person){
			$this->addError($attr, "No hay ningún usuario con esta dirección de correo electrónico.");
            return false;
		}
		//print "sss";
	}

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     */
    public function sendEmail()
    {
        /* @var $user User */
		$person = \backend\modules\user\models\User::find()
			->select('dmc_user.*, dmc_person.email')
			->leftJoin('dmc_person', 'dmc_user.persona_id = dmc_person.idp')
			->where(['dmc_user.username' => $this->email])
			->orWhere(['dmc_person.email' => $this->email])
			->andWhere(['in', 'dmc_user.status', [1, 2]])
			->one();
		/*$person = \backend\modules\user\models\Personas::findOne([
            'status' => 1,
            'email' => $this->email,
        ]);*/
		if(!$person){
            return false;
		}
        /*$user = \backend\modules\user\models\User::findOne([
            //'status' => User::STATUS_ACTIVE,
            //'persona' => $this->email,
            'persona_id' => $person->persona->idp,
        ]);*/
		$user = $person;

        if (!$user) {
            return false;
        }
        
		//print "________________";
		/*print_r($user);
		print "++++++++++++++++";
		Yii::$app->end();*/
        if (!\backend\modules\user\models\User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
			//$user->contrasena1=$user->password;
			//$user->contrasena2=$user->password;
            if (!$user->save()) {
				//print_r($user->getErrors()); exit();
				return false;
            }
			//print_r($user->getErrors());
        }
        /*Yii::$app->mailer->compose(['html'=>'layouts/cobranza'], ['payItem'=>$payItem, 'model'=>$model, 'codePay'=>$pago->codigoPago])
        ->setTo($emails)
        ->setFrom([ 'ventas@grupoalcos.com' => 'Cobranza Grupo Alcos S.A.'])
        ->setSubject('Cobranza Realizado Cod. '.($model->codigoTransac?$model->codigoTransac:'Pendiente'))
        //->setSubject('Pedido Realizado Cod. '.($model->codigo_transac?$model->codigo_transac:'Pendiente'))
        //->setHtmlBody('<h1>Nota de Venta</h1>')
        ->send();*/
        $resetLink = Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'passwordResetToken-html'],
            	['user' => $user, 'resetLink'=>$resetLink]
            )
            ->setFrom(['ventas@grupoalcos.com' => 'Grupo Alcos S.A.'])
            ->setTo($this->email)
            ->setSubject('Restablecer contraseña de GRUPO ALCOS S.A.')
            ->send();
    }
}
