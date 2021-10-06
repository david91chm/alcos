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
$this->title = Yii::t('app', 'Activar usuario');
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
            <?php $form = ActiveForm::begin([
		'options' => [
			'class' => 'form-signin',
			'style' => 'max-width: 400px;'
		],
		'fieldConfig' => [
			//'template' => "{label}\n<div class=\"col-md-9 col-xs-9\">{input}</div>\n<div class=\"col-md-12\">{error}</div>",
			'template' => "{label}{input}{error}",
			//'labelOptions' => ['class' => 'sr-only'],
		],
	]); ?>
    <h2 class="form-signin-heading"><?= Html::encode($this->title) ?></h2>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true, 'placeholder'=>'Nombre de Usuario', 'disabled'=>true]) ?>

    <?= $form->field($model, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'Contraseña']) ?>
	
    <?= $form->field($model, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>'Repita la Contraseña']) ?>

    <div class="form-group">
        <?= Html::submitButton('Activar', ['class' => 'btn btn-lg btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	
</div>
</div>

</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>