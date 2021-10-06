<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
	<?= $this->registerCssFile(Yii::getAlias('@web') . '/font/web-fonts-with-css/css/fontawesome-all.css'); ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
	<style>
	.model_list h1{
		float:left;
		min-height:60px;
		margin:0;
		max-width:70%;
		font-size:25px;
	}
	.model_list p{
		max-width:30%;
		margin:0;
		padding-top:15px;
		min-height:60px;
		float:right;
	}
	.grid-view{clear:both}
	.navbar-inverse .navbar-brand {
		color: #fff;
	}
	.navbar-inverse .navbar-nav > li > a, .navbar-inverse .navbar-nav > li > form button {
		color: #fff;
	}
	</style>
</head>
<body>
<?php $this->beginBody() ?>
<div class="wrap">
    <?php
    NavBar::begin([
        //'brandLabel' => Yii::$app->name,
        'brandLabel' => 'Usuarios',
        'brandUrl' => Yii::$app->homeUrl,
        /*'options' => [
            'class' => 'navbar-inverse navbar-fixed-top',
        ],*/
		'options' => [
            'class' => 'navbar-inverse navbar-fixed-top',
			'style' => 'background-color:#207cca;border-color: #207cca;'
        ],
    ]);
    $menuItems = [
        ['label' => 'Personas', 'url' => ['/user/personas/index']],
        ['label' => 'Usuarios', 'url' => ['/user/usuario/index']],
        ['label' => 'Tipo de Usuarios', 'url' => ['/user/typeuser/index']],
    ];
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    } else {
        $menuItems[] = '<li>'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                'Logout (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout']
            )
            . Html::endForm()
            . '</li>';
    }
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav navbar-right'],
        'items' => $menuItems,
    ]);
    NavBar::end();
    ?>

    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="pull-left">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>

        <p class="pull-right">Desarrollado por <a href="https//conectica.bo" target="_blank">Conéctica</a></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
