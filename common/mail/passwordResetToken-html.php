<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */

//$resetLink = Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
?>


<center><img src="<?= Yii::$app->urlManagerFrontend->createAbsoluteUrl('/')."images/alcos.png" ?>" width="100"></center>
<h1>Restablecer contraseña</h1>
<h3>Hola <?= $user->username ?>.</h3>
<p>Para activar tu cuenta ingresa <a href="<?= $resetLink ?>" width="150"><b>aquí.</b></a>
<br><br>O copia y pega este enlace en tu navegador <a href="<?= $resetLink ?>" width="150"><b><?= $resetLink ?></b></a></p>
<br/>Un saludo,<br/><br/>El equipo de Grupo Alcos S.A.