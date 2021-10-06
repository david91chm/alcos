<?php

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $name;
    public $lastName;
    public $email;
    public $subject;
    public $body;
    public $verifyCode;
	public $phone;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // name, email, subject and body are required
            [['name', 'lastName', 'email', 'subject', 'body'], 'required'],
        	['phone', 'integer'],
            // email has to be a valid email address
            ['email', 'email'],
            // verifyCode needs to be entered correctly
            ['verifyCode', 'captcha'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
        	'name'=>'Nombres',
        	'lastName'=>'Apellidos',
        	'email'=>'Correo electrónico',
        	'phone'=>'Teléfono o celular',
        	'body'=>'Comentario',
            'verifyCode' => 'Código de verificación',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail($email){
    	$html ='
			<!DOCTYPE html>
<html>
<head>
	<title>Atención al cliente Grupo Alcos S.A.</title>
</head>
<body>
	<h3>Atención al cliente Grupo Alcos S.A.</h3>
	<p><b>Nombre:</b> '.$this->name.'</p>
	<p><b>Apellidos:</b> '.$this->lastName.'</p>
	<p><b>Teléfono o Celular:</b> '.$this->phone.'</p>
	<p><b>Correo Electrónico:</b> '.$this->email.'</p>
	<p><b>Mensaje:</b><br> '.$this->body.'</p>
</body>
</html>
		';
        return Yii::$app->mailer->compose()
            ->setTo($email)
            ->setFrom(['ventas@grupoalcos.com' => 'Atención al cliente Grupo Alcos S.A.'])
            ->setSubject($this->subject)
            ->setHtmlBody($html)
            ->send();
    }
}
