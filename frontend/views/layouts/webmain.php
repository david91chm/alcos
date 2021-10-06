<?php

/* @var $this \yii\web\View */
/* @var $content string */
use yii\helpers\Html;
use yii\helpers\Url;
use frontend\assets\AppAsset;
use common\widgets\Alert;

AppAsset::register ( $this );
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
<link rel="shortcut icon"
	href="<?= yii::$app->request->BaseUrl; ?>/images/favicon.png">
<meta charset="<?= Yii::$app->charset ?>">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="title" content="Grupo Alcos">
<meta name="description"
	content="Grupo Alcos S.A., una empresa destacada en el mercado farmacéutico boliviano, líder en la fabricación y comercialización de medicamentos.">
<meta name="keywords"
	content="Grupo alcos, farmacéutico boliviano, medicamentos, productos,farmacias">
<meta name="robots" content="index, nofollow">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="language" content="Spanish">
<meta name="revisit-after" content="5 days">
<meta name="author" content="David Mamani (Conectica)">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
	<link rel="stylesheet" href="<?= Yii::$app->urlManagerBackend->BaseUrl; ?>/theme/vendor/font-awesome/css/font-awesome.min.css" type="text/css">
    <style>
.navbar-toggle {
	position: relative;
	float: right;
	padding: 24px 10px;
	margin-top: 8px;
	margin-right: 15px;
	margin-bottom: 8px;
	background: url(../images/list.png) no-repeat center;
	border: 1px solid transparent;
	border-radius: 4px;
}

#menu_alcos .navbar-header .navbar-brand img {
	width: 80px;
}
</style>
</head>
<body>
<?php $this->beginBody(); ?>
<div class="wrap">
		<nav id="menu_alcos" class="navbar-fixed-top"
			style="margin-bottom: 0px !important;">
			<div class="container-fluid">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse"
						data-target="#w0-collapse">
						<span class="sr-only">Toggle navigation</span> <span
							class="icon-bar"></span> <span class="icon-bar"></span> <span
							class="icon-bar"></span>
					</button>
					<a class="navbar-brand" href="/"> <img
						src="<?= yii::$app->request->BaseUrl; ?>/images/alcos1.png"
						alt="Logo Alcos" />
					</a>
				</div>
				<div id="w0-collapse" class="collapse navbar-collapse">
				<?php
				$url = Yii::$app->request->get ( 'url' );
				// $urlId=Yii::$app->request->getQueryParam("#");
				$menu = [ 
						'index',
						'politicas',
						'productos',
						'Productos-Naturalcos',
						'farmacovigilancia',
						'blog',
						'contactos',
						'Unete',
						'#'
				];
				$key = array_search ( $url, $menu );
				$menu [$key] = 'active';

				?>
				<ul id="top-navigation" class="navbar-nav navbar-left nav">
						<li><a class="<?= $menu[0] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'index']) ?>">Inicio</a></li>
						<li><a class="<?= $menu[1] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'politicas']) ?>">Nosotros</a></li>
						<li><a class="<?= $menu[2] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'productos']) ?>">Productos</a></li>
						<li><a class="<?= $menu[3] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'Productos-Naturalcos']) ?>">Naturalcos</a></li>
						<li><a class="<?= $menu[4] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'farmacovigilancia']) ?>">Farmacovigilancia</a></li>
						<!--li><a class="<?= $menu[5] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'blog']) ?>">Noticias</a></li-->
						<li><a class="<?= $menu[6] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'contactos']) ?>">Contactos</a></li>
						<li><a class="<?= $menu[7] ?>"
							href="<?= Url::to(['/site/page', 'url'=>'Unete']) ?>">Únete</a></li>
					</ul>
					<ul class="nav navbar-nav navbar-right">
					<?php
					$pr = new \backend\models\Promocion ();
					$listPromo = $pr->getActivePromos ();
					$qty = 0;
					if (isset ( Yii::$app->session ["cart"] )) {
						$qty = count(Yii::$app->session["cart"]);
					}
					$displayPromo = 'none';
					if (count ( $listPromo ) > 0)
						$displayPromo = 'block';
					?>
					<li id="promociones" style="display: <?= $displayPromo ?>"><a
							href="#" data-toggle="modal" data-target="#myModal1"
							class=""
							title="Hay promociones vigentes"> <span
								class="glyphicon glyphicon-info-sign animated pulse infinite"></span></a>
					</li>
					<li id="button_dmc_cart" style="display: block">
						<a href="<?= Url::to(['/account/cart']) ?>">
						<span class="glyphicon glyphicon-shopping-cart"></span>
						<span id="qty-cart"><?= $qty ?></span>
						</a>
					</li>
					<li class="dropdown">
					<?php
					if (Yii::$app->user->isGuest) {
						print Html::a ( '<span class="glyphicon glyphicon-user"></span> Iniciar Sesión', [ 
								'/site/login'
						] );
					} else {
						$model = \backend\modules\user\models\User::findOne ( Yii::$app->user->identity->id );
						?>
						<a href="#" class="dropdown-toggle" data-toggle="dropdown"
							role="button" aria-haspopup="true" aria-expanded="false"><?= substr($model->username, 0, 12)."..." ?> <span
								class="caret"></span></a>
						<?php
						$link = Html::beginForm ( [ 
								'/site/logout'
						], 'post' ) . Html::submitButton ( 
								// '<span class="icon-user"></span> Cerrar SesiÃ³n',
								'<span class="glyphicon glyphicon-lock"></span>Salir', [ 
										'class' => 'btn btn-link logout',
										'title' => 'Cerrar Sesión'
								] ) . Html::endForm ();
						?>
							<ul class="dropdown-menu">
								<li><?= Html::a('<span class="glyphicon glyphicon-user"></span> Mi cuenta',['/account']) ?></li>
								<li><?= $link ?></li>
								<!--<li role="separator" class="divider"></li>
								<li><a href="#">Separated link</a></li>-->
							</ul>
					<?php } ?>
					</li>
						<!--<a href="<?= Url::to(['site/login']) ?>"><span class="icon-user"></span> Iniciar SesiÃ³n</a></li>-->
					</ul>
				</div>
			</div>
		</nav>
		<div class="container-fluid">
        <?php 
/*
					 * Breadcrumbs::widget([
					 * 'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
					 * ])
					 */
								?>

    </div>
  <div style="padding-top: 95px;">
  <div class="container">
  	<?php $alert = Alert::widget(); print $alert?'<br/>'.$alert:''?>
  </div>
  <?= $content ?>
  </div>
	</div>
	<div class="modal fade" id="myModal1" tabindex="-1" role="dialog"
		aria-labelledby="myModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header" style="background-color: #fdb913">
					<button type="button" class="close" data-dismiss="modal"
						aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					<h4 class="modal-title" id="myModalLabel">Promociones Vigentes</h4>
				</div>
				<div class="modal-body">
					<table class="table">
						<thead>
							<tr>
								<th>Tipo</th>
								<th>Fecha de Inicio</th>
								<th>Fecha de término</th>
								<th>Descripción</th>
							</tr>
						</thead>
						<tbody>
			<?php
			foreach ( $listPromo as $key => $pr ) {
				?>
				<tr>
					<?php
				$fi = new \DateTime ( $pr ["fIni"] );
				$ff = new \DateTime ( $pr ["fFin"] );
				$imgTipo = 'icon_promo.png';
				if ($pr ["tipoCondicion"] == 1)
					$imgTipo = 'promo_desc.png';
				else if ($pr ["tipoCondicion"] == 3)
					$imgTipo = 'promo_regalo.png';
				else if ($pr ["tipoCondicion"] == 4)
					$imgTipo = 'promo_producto.png';
				?>
					<td><img alt="Promociones"
									src="<?= Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgTipo ?>"
									width="50"></td>
								<td><?= $fi->format('d/m/Y H:i') ?></td>
								<td><?= $ff->format('d/m/Y H:i') ?></td>
								<td><?= $pr["descripcion"] ?></td>
							</tr>
			<?php } ?>
			</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default button-sp"
						data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
	<div style="background-color: #717272;">
		<footer class="container-fluid text-center">
			<div class="row" style="padding-top: 20px;">
				<div class="col-md-3 text-center"
					style="border-right: 1px solid #999;">
					<p style="color: #fff; font-size: 13px;">DESCARGA LA APLICACIÓN
						MÓVIL</p>
					<a href="<?= Url::to(['/site/page', 'url'=>'aplicaciones']) ?>"
						class="boton button-spa"><img title="Google Play"
						src="<?= Yii::$app->request->BaseUrl ?>/images/google-play.png"
						width="40px"> </a> <a
						href="<?= Url::to(['/site/page', 'url'=>'aplicaciones']) ?>"
						class="boton button-spa"><img title="App Store"
						src="<?= Yii::$app->request->BaseUrl ?>/images/apple.png"
						width="40px"> </a>

				</div>
				<div class="col-md-6">
					<h5 style="color: #fff">
						<b>Correo electrónico:</b> info@grupoalcos.com
					</h5>
					<h5 style="color: #fff">
						<b>Teléfono piloto:</b> (591-2) 2750075
					</h5>
					<h5 style="color: #fff">
						<b>Dirección:</b> Calle 7 Nro. 235 Esq. Antonio Diaz Villamil,
						Zona Obrajes La Paz - Bolivia
					</h5>
				</div>


				<div class="col-md-3 text-center"
					style="border-left: 1px solid #999;">
					<p style="color: #fff; font-size: 13px;">SÍGUENOS EN NUESTRAS REDES
						SOCIALES</p>
					<a class="boton button-spa"
						href="https://www.facebook.com/grupoalcossa/" target="_blank"><img
						title="Facebook"
						src="<?= Yii::$app->request->BaseUrl ?>/images/fb.png"
						width="40px"> </a>
					<a class="boton button-spa" href="https://instagram.com/grupo_alcos_s.a?igshid=1mofpsj11pv0t" target="_blank">
						<i class="fa fa-instagram" style="font-size: 40px; color: #FDB913;"></i>
					</a>
					<!--<a class="boton button-spa" href="#" target="_blank"><img title="Youtube" src="<?= Yii::$app->request->BaseUrl ?>/images/u.png" width="40px"> </a>
  <a class="boton button-spa" href="#" target="_blank"><img title="Linkedin" src="<?= Yii::$app->request->BaseUrl ?>/images/li.png" width="40px"> </a>-->
				</div>
			</div>

			<p class="text-center" style="color: #fff; font-size: 12px;">Grupo Alcos S.A.</p>

		</footer>
	</div>
	<div class="modal fade" tabindex="-1" role="dialog" id="modal_index">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header" style="background: #fece1a; color: #fff;">
					<button type="button" class="close" data-dismiss="modal"
						aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					<h2 class="modal-title text-center">¡ATENCIÓN!</h2>
				</div>
				<div class="modal-body">
					<p>GRUPO ALCOS S.A. admite que Internet es un medio de comunicación
						global; sin embargo, la industria farmacéutica está sujeta al
						marco regulatorio del país. La información incluida en esta
						sección, es para uso exclusivo de profesionales médicos.</p>
					<p>Cualquier usuario que desee información sobre nuestros
						productos, deberá consultar con su médico.</p>
					<p>
						<b>GRUPO ALCOS S.A. no se hace responsable por el uso indebido de
							la información incluida en esta sección.</b>
					</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-warning" data-dismiss="modal">ACEPTAR</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
	<!-- /.modal -->
	<div id="modalAddCart" class="modal fade bs-example-modal-sm"
		tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" style="height: 115px;">
		<div class="modal-dialog modal-sm" role="document">
			<div class="modal-content">
				<div class="modal-body" id="" role="alert" style="padding: 0px;">
					<div class="" role="alert" style="margin-bottom: 0px;">
						<span class=""></span>						
					</div>
				</div>
			</div>
		</div>
	</div>
<?php $this->endBody() ?>
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5ac3f22c4b401e45400e5117/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
</body>
</html>
<?php $this->endPage() ?>
