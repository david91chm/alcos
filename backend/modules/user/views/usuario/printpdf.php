<?php

//use yii\helpers\Html;
use Endroid\QrCode\QrCode;

//return $listRadioButton[$model->tipoUser->type_access];
$data = \backend\modules\user\models\User::find()->select("password_reset_token, otros, persona_id, auth_key")->andWhere(["in", "idu", $dataKeys])->all();
$userFront = [3, 4, 5];
foreach ($data as $model) {
	//$data = 'Código Cliente: '.$model->otros.' Clave: '.$model->password_reset_token;
	$data = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['site/activate-key', 'token' => $model->password_reset_token]);
	if(in_array($model->tipo_user, $userFront))
		$data = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['site/activate-key', 'token' => $model->password_reset_token]);
	$qrCode = new QrCode($data);
?>
    <h2 style="text-align:center; padding-bottom: 0px;">Documento de Activación de Cuenta</h2>
    <p>Estimado Cliente: <?= $model->persona->razon_social ?></p>
    <p>A continuación, se detalla el código de cliente asignado y la contraseña para el ingreso a la página web de Alcos:</p>
	<!--p><?php //print $data ?></p-->
	<p><b>CÓDIGO CLIENTE: </b> <?= $model->otros ?></p>
	<p><b>CLAVE: </b><?= $model->auth_key ?></p>
	<p>También puede ingresar con el código QR a continuación:</p>
	<p align="center">
		<?php echo '<img src="'.$qrCode->writeDataUri().'" alt="QR Code" />'; ?>
	</p>
	<p>Le recordamos que la página de Alcos cuenta con todas las medidas de seguridad para proteger los
datos del usuario.</p>
	<p>Los datos detallados en este formulario son confidenciales, por lo que la contraseña debe ser cambiada
una vez que ingrese a la página web.</p>
	<p>Alcos no se hace responsable por el ingreso de terceras personas a las cuentas asignadas.</p>
	<br/><br/><br/><br/><br/><br/><br/>
<?php } ?>