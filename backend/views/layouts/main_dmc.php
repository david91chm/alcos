<?php
/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;
use yii\helpers\Url;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= $this->registerCssFile(Yii::getAlias('@web') . '/font/web-fonts-with-css/css/fontawesome-all.css'); ?>
        <?= Html::csrfMetaTags() ?>
        <title>Grupo Alcos: <?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="wrap" id="wrapper">
            <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0; background-color:#FDB913;">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?= Yii::$app->homeUrl; ?>">
                	<img alt="Logo Alcos" src="<?= Yii::$app->request->baseUrl ?>/media/alcos-w.png"/>
                	Sistema Alcos
                </a>
            </div>

            <ul class="nav navbar-top-links navbar-right">
                <li>
                  <a href="<?= Url::to(['notificaciones/']); ?>"><i class="fa fa-bell fa-fw"></i> Notificaciones</a>
                </li>

                <li>
                  <a href="<?= Url::to(['sesiones/']); ?>"><i class="fa fa-user fa-fw"></i> Accesos</a>
                </li>
                  <!-- /.dropdown -->
        <!--        <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
                        </li>
                        <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="login.html"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                        </li>
                    </ul>
                </li>-->
                <!-- /.dropdown -->
				<li>
				<?php
				if (Yii::$app->user->isGuest) {
					$link =Html::a('<span class="icon-user"></span> Iniciar Sesión',['/site/login']);
				} else {
					$link=Html::beginForm(['/site/logout'], 'post')
					. Html::submitButton(
							'<i class="fa fa-sign-out fa-fw"></i> Cerrar Sesión',
							['class' => 'btn btn-link logout']
							)
							. Html::endForm();
							//$link =Html::a('<span class="icon-user"></span> Mi cuenta',['/account']);
				}
    			?>
				<li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <?= Html::a('Mi perfil', ['/user/usuario/me']) ?>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <?= $link ?>
                        </li>
                    </ul>
                </li>
    
            </ul>
            <!-- /.navbar-top-links -->
        </nav>
		<div id="page-wrapper" class="container-fluid">
			<?= $content ?>
        </div>
       </div>


        <?php $this->registerJs('/*var alto = $(window).height();  $("#contenido").height(alto-60)*/', \yii\web\View::POS_READY); ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
