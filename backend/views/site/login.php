<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;
use yii\widgets\ActiveForm;

AppAsset::register($this);
$this->title = Yii::t('app', 'Admin - Iniciar Sesión');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
	<link href="<?= Yii::$app->request->BaseUrl ?>/css/signin.css" rel="stylesheet">
</head>
<body>
<?php $this->beginBody() ?>

<div class="wrap">
    <div class="container">
<?php



/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
            <?php $form = ActiveForm::begin(
			[
				'id' => 'login-form',
				'options' => [
					'class' => 'form-signin'
				],
				'fieldConfig' => [
					//'template' => "{label}\n<div class=\"col-md-9 col-xs-9\">{input}</div>\n<div class=\"col-md-12\">{error}</div>",
					'template' => "{label}{input}{error}",
					'labelOptions' => ['class' => 'sr-only'],
				],
			]
			); ?>

				<h1 class="form-signin-heading"><?= Html::encode("Iniciar Sesión") ?></h1>
				
                <?= $form->field($model, 'username')->textInput(['autofocus' => false, 'placeholder'=>'Nombre de Usuario']) ?>

                <?= $form->field($model, 'password')->passwordInput(['placeholder'=>'Contraseña']) ?>

                <?php $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="form-group">
                    <?= Html::submitButton('Ingresar', ['class' => 'btn btn-lg btn-primary btn-block', 'name' => 'login-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
    <div class="row">
        <div class="col-lg-5">
        </div>
    </div>
</div>
</div>

</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>