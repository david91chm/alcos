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
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="wrap">
            <?php
            NavBar::begin([
                //'brandLabel' => Yii::$app->name,
                'brandLabel' => 'Sistema Alcos',
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                    'class' => 'navbar navbar-default navbar-inverse navbar-fixed-top',
                ],
            ]);
            $menuItems = [
                ['label' => 'Usuarios', 'url' => ['/user/usuario/index']],
                ['label' => 'Contenidos Web', 'url' => ['/cms/']],
                //['label' => 'Configuracion', 'url' => ['/cms/']],
                [
                    'label' => 'Configuracion',
                    'items' => [
                        ['label' => 'Precio de Productos', 'url' => '/admin/productoprecio/index'],
                        ['label' => 'Web System', 'url' => '/admin/site/soap'],
                        //'<li class="divider"></li>',
                        //'<li class="dropdown-header">Dropdown Header</li>',
                        ['label' => 'Level 1 - Dropdown B', 'url' => '#'],
                    ],
                ],
            ];
            if (Yii::$app->user->isGuest) {
                $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
            } else {
                $menuItems[] = '<li>'
                        . Html::beginForm(['/site/logout'], 'post')
                        . Html::submitButton(
                                'Cerrar (' . Yii::$app->user->identity->username . ')', ['class' => 'btn btn-link logout']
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

            <div class="container-fluid">
                <div class="row ">
                    <div class="col-xs-2 navbar-inverse" style="padding:0px">
                        <br/>
                        <br/>
                        <br/>
                        <div class="list-group">
                            <a href="<?= Url::to(['clase/']); ?>" class=" list-group-item BUTTON_NPW">Clasessss</a>
                            <a href="<?= Url::to(['clase/subindex/']); ?>" class="list-group-item BUTTON_NPW">Sub Clases</a>
                            <a href="<?= Url::to(['producto/']); ?>" class="list-group-item BUTTON_NPW">Productos</a>
                            <a href="<?= Url::to(['sintomas/']); ?>" class="list-group-item BUTTON_NPW">Sintomas</a>
                            <a href="<?= Url::to(['pedido/']); ?>" class="list-group-item BUTTON_NPW">Pedidos</a>
                            <a href="<?= Url::to(['comentarios/']); ?>" class="list-group-item BUTTON_NPW">Comentarios</a>
                            <a href="<?= Url::to(['promociones/']); ?>" class="list-group-item BUTTON_NPW">Promociones</a>
                        </div>


                        <!--div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingOne">
                                    <h4 class="panel-title">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Group Item #1
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                    <div class="panel-body">
                                        Items
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingTwo">
                                    <h4 class="panel-title">
                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Group Item #2
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                    <div class="panel-body">
                                        Items
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingThree">
                                    <h4 class="panel-title">
                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            Group Item #3
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                    <div class="panel-body">
                                        Items
                                    </div>
                                </div>
                            </div>
                        </div-->


                    </div>
                    <div class="col-xs-10" id="contenido">
                        <?= Breadcrumbs::widget(['links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : []]) ?>
                        <?= Alert::widget() ?>
                        <?= $content ?>
                    </div>
                </div>
            </div>
        </div>


        <?= $this->registerJs('var alto = $(window).height(); alert("gol")  $("#contenido").height(alto-60)', \yii\web\View::POS_READY); ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
