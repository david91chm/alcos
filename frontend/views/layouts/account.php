<?php
use yii\helpers\Url;
use frontend\assets\AppAsset;
AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset=utf-8>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alcos</title>
        <!-- Load Roboto font -->
        <link href='http://fonts.googleapis.com/css?family=Roboto:400,300,700&amp;subset=latin,latin-ext' rel='stylesheet' type='text/css'>
        <!-- Load css styles -->
		<?= \yii\helpers\Html::csrfMetaTags() ?>
		<?php //$this->head() ?>
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/bootstrap.css" />
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/bootstrap-responsive.css" />
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/style.css" />
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/pluton.css" />


        <link rel="stylesheet" type="text/css" href="<?= Yii::$app->request->BaseUrl; ?>/css/jquery.cslider.css" />
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/jquery.bxslider.css" />
      <!--  <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/animate.css" />-->
        <link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/alcos.css" />
        <!-- Fav and touch icons -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?= yii::$app->request->BaseUrl; ?>/images/ico/apple-touch-icon-144.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?= yii::$app->request->BaseUrl; ?>/images/ico/apple-touch-icon-114.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?= yii::$app->request->BaseUrl; ?>/images/apple-touch-icon-72.png">
        <link rel="apple-touch-icon-precomposed" href="<?= yii::$app->request->BaseUrl; ?>/images/ico/apple-touch-icon-57.png">
        <link rel="shortcut icon" href="<?= yii::$app->request->BaseUrl; ?>/images/alcos.png">
    </head>

    <body>
	<?php $this->beginBody() ?>
        <div class="navbar">
            <div class="navbar-inner">
                <div class="container-fluid">
                    <a href="#" class="brand">
                        <img src="<?= yii::$app->request->BaseUrl; ?>/images/alcos1.png" style="height:85px; width:85px;" alt="Logo" />
                        <!-- This is website logo -->
                    </a>
                    <!-- Navigation button, visible on small resolution -->
                    <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                        <i class="icon-menu"></i>
                    </button>
                    <!-- Main navigation -->
                    <div class="nav-collapse collapse pull-left">
                        <ul class="nav" id="top-navigation">
                            <li><a href="<?= Url::to(['/site/index']) ?>">Inicio</a></li>
                            <li><a href="<?= Url::to(['/site/politica', '#'=>'antecedentes']) ?>">Nosotros</a></li>
                            <li><a href="<?= Url::to(['/site/index', '#'=>'portfolio']) ?>">Productos</a></li>
                            <li><a href="<?= Url::to(['/site/index', '#'=>'about']) ?>">Farmacovigilancia</a></li>
                            <li><a href="<?= Url::to(['/site/blog', '#'=>'blog']) ?>">Noticias</a></li>
                            <li><a href="<?= Url::to(['/site/contactos', '#'=>'contact']) ?>">Contactos</a></li>
                        </ul>
                    </div>
                    <div class="nav-collapse collapse pull-right">
                        <ul class="nav" >
                      <!--      <li><a href="<?= Url::to(['site/pedidos']) ?>"> <span class="glyphicon glyphicon-shopping-cart"></span> Pedidos</a></li>-->
                            <li><a href="<?= Url::to(['site/login']) ?>"><span class="icon-user"></span> Iniciar SesiÃ³n</a></li>
                        </ul>
                    </div>
                    <!-- End main navigation -->
                </div>
            </div>
        </div>
		<div class="section primary-section" id="web">
            <div class="triangle"></div>
            <div class="container text-center">
				<?= $content ?>
			</div>
        </div>
        <!-- Footer section start -->
        <footer class="container text-center">
            <br>
          <div class="row-fluid">
            <div class="span3 text-center" style="border-right: 1px solid #999;">
              <p style="color:#fff">DESCARGA LA APLICACIÃ“N MÃ“VIL EN TU CELULAR</p>
            <a class="boton button-spa" href="#"><img title="Google Play" src="<?= Yii::$app->request->BaseUrl ?>/images/google-play.png" width="40px" > </a>
            <a class="boton button-spa" href="#"><img title="App Store" src="<?= Yii::$app->request->BaseUrl ?>/images/apple.png" width="40px"> </a>

              </div>
          	<div class="span6">
              <h5 style="color:#fff"><b>Correo electrÃ³nico:</b> info@grupoalcos.com</h5>
          			<h5 style="color:#fff">	<b>TelÃ©fono piloto:</b> (591-2) 2750075 <b> | LÃ­nea gratuita:</b> 800108088</h5>
	               <h5 style="color:#fff"> <b>DirecciÃ³n:</b> Calle 7 Nro. 235 Esq. Antonio Diaz Villamil, Zona Obrajes La Paz - Bolivia</h5>
          	</div>


              <div class="span3 text-center" style="border-left: 1px solid #999;">
                <p style="color:#fff">SÃ�GUENOS EN NUESTRAS REDES SOCIALES</p>
              <a class="boton button-spa" href="#" target="_blank"><img title="Facebook" src="<?= Yii::$app->request->BaseUrl ?>/images/fb.png" width="40px" > </a>
              <a class="boton button-spa" href="#" target="_blank"><img title="Youtube" src="<?= Yii::$app->request->BaseUrl ?>/images/u.png" width="40px"> </a>
              <a class="boton button-spa" href="#" target="_blank"><img title="Linkedin" src="<?= Yii::$app->request->BaseUrl ?>/images/li.png" width="40px"> </a>
              </div>
            </div>

          <p class="text-center" style="color:#fff">  Â©2018 ConÃ©ctica - Grupo Alcos S.A.</p>

        </footer>
        <!-- Footer section end -->
        <!-- ScrollUp button start -->
        <div class="scrollup">
            <a href="#">
                <i class="icon-up-open"></i>
            </a>
        </div>
        <!-- ScrollUp button end -->
        <!-- Include javascript -->
		<?php $this->endBody() ?>
        <script src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.mixitup.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/bootstrap.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/modernizr.custom.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.bxslider.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.cslider.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.placeholder.js"></script>
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/jquery.inview.js"></script>
        <!-- Load google maps api and call initializeMap function defined in app.js -->

        <!-- css3-mediaqueries.js for IE8 or older -->
        <!--[if lt IE 9]>
            <script src="js/respond.min.js"></script>
        <![endif]-->
        <script type="text/javascript" src="<?= yii::$app->request->BaseUrl; ?>/js/app.js"></script>
    </body>
</html>
<?php $this->endPage() ?>
