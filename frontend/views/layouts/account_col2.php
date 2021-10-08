<?php
use yii\helpers\Html;
use yii\helpers\Url;
$user=Yii::$app->controller->user;
$this->beginContent('@app/views/layouts/webmain.php');
/*$this->registerJs("

	", yii\web\View::POS_READY,
    'my-button-handler'
);*/
?>
<div style="background-color:#fff; padding-top:20px; padding-bottom:20px;">
<div class="container">
<div class="row">
	<div class="col-md-3">
		<div class="col-md-12" align="center">
			<!--<img src="<?= Yii::$app->request->BaseUrl."/images/foto_perfil.jpg" ?>" class="img-responsive img-portfolio img-hover" width="120" alt="imagen"/>-->
		</div>
		<div class="col-md-12">
			<p class="text-center">
				<b><?= $user->persona->first_name . " " . $user->persona->last_name ?></b><br/>
				<!--<?= Yii::$app->controller->getRoute()?>-->
			</p>
		</div>
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading"><b>Mi Cuenta</b></div>
				<!--<div class="panel-body">
					<?php if($user->tipo_user==5){ ?>
					<a href="#">Estudios MÃ©dicos</a><br/>
				<?php } ?>					
					
				</div>-->
				<ul class="list-group">
					<li class="list-group-item"><?= Html::a("<i class='fa fa-user'></i>&nbsp;&nbsp; Perfil", ["/account/perfil"], []) ?></li>
					<li class="list-group-item"><?= Html::a("<i class='fa fa-money'></i>&nbsp;&nbsp; ALCOCA$"."H", ['alcocash'], []) ?></li>
					<li class="list-group-item"><?= Html::a("<i class='fa fa-shopping-cart'></i>&nbsp;&nbsp; Mis pedidos", ["/account/cart"], []) ?></li>
				  	<li class="list-group-item"><?= Html::a("<i class='fa fa-list-alt'></i>&nbsp;&nbsp; Historial de pedidos", ["/account/pedidos"], []) ?></li>
				  	<li class="list-group-item"><?= Html::a("<i class='fa fa-file-text-o'></i>&nbsp;&nbsp; Mis facturas", ["/account/saldodeudor"], []) ?></li>
				 	<li class="list-group-item"><?= Html::a("<i class=\"fa fa-credit-card-alt\" aria-hidden=\"true\"></i>
&nbsp;&nbsp; Historial de pagos", ["/account/pagos"], []) ?></li>
				 	<!--<a href="<?= Url::to(['/']) ?>">Consultas</a><br/>
				 	<a href="<?= Url::to(['/account/creditodisp']) ?>">Crédito</a>-->
					<li class="list-group-item"><?= Html::a('<i class="fa fa-key"></i>&nbsp;&nbsp; Cambiar contraseña', ['change-password']) ?></li>
				</ul>
			</div>
		</div>
		<div class="col-md-12 text-center">
				<a href="#" type="btn" class="btn button-sp">Estudios Médicos</a>
		</div>
		<div class="col-md-12">
			<?php $data = \backend\models\Files::find()->andWhere(['category'=>1, 'publicar'=>1])->orderBy(['id'=>SORT_DESC])->one();
			if($data){ ?>
			<h4 style="margin-left:23px; color:#fdb913"><b>CATÁLOGO DE PRODUCTOS / LISTA DE PRECIOS</b> </h4>
			<a href="<?= $data->fileUrl ?>" target="_blank"><img src="<?= Yii::$app->request->BaseUrl ?>/images/catalogo_fin.png" alt="" style="width:250px;"></a>
			<?php } ?>
		</div>
		<nav class="vertical">
			<ul style="padding-left: 0px;">
				<li style="list-style-type:none;"><h4 class="text-center">Servicios</h4>
					<ul class="nav menu_left_buttons text-center" >
						<!--<li class="filter active">
							<a  title="Ver Farmacias" style="color:#fff;" href="<?= Url::to(['/site/farmacias'])?>" data-id="0"><b> <img src="<?= Yii::$app->request->BaseUrl ?>/images/b2.png" alt="" style="width:20px;"> VER FARMACIAS</b> </a>
						</li>-->
						<li class="filter active">
							<a  title="Ver Médicos" style="color:#fff;" href="<?= Url::to(['/site/medicos'])?>" data-id="0"><b><img src="<?= Yii::$app->request->BaseUrl ?>/images/b3.png" alt="" style="width:20px;"> CLUB MEDIALCOS</b> </a>
						</li>
						<?php $vadem = \backend\models\Files::find()->andWhere(['category'=>0, 'publicar'=>1])->orderBy(['id'=>SORT_DESC])->one();
						if($vadem){ ?>
						<li class="filter active">
							<a href="<?= $vadem->fileUrl ?>" target="_blank" title="Ver Vademecum" style="color:#fff;" data-id="0"><img src="<?= Yii::$app->request->BaseUrl ?>/images/b1.png" alt="" style="width:20px;"> VER VADEMECUM</a>
						</li>
						<?php } ?>
					</ul>
		    </li>
		  </ul>
		</nav>

	</div>
	<div class="col-md-9" id="contentApp1">
		<?= $content; ?>
	</div>
</div>
</div>
</div>
<?php $this->endContent(); ?>
