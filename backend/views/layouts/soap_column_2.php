<?php
use yii\helpers\Html;
use yii\helpers\Url;
use backend\models\SoapCli;

//$user=Yii::$app->controller->user;
$client = new SoapCli('http://172.16.1.9/alcws/datos.asmx?WSDL');
//print '<pre>';
//print_r($client->__getFunctions());
//$listFuncions=$client->__getTypes();
//print_r($client->__getFunctionsNames());
//print '</pre>';
$listFuncions=$client->__getFunctionsNames();
$this->beginContent('@app/views/layouts/main_dmc.php'); ?>
<div class="row">
	<div class="col-md-3" style="margin-left:-15px;">
		<div class="navbar-default sidebar" role="navigation" style="background-color:#F9E6BD;">
			<div class="sidebar-nav navbar-collapse">
				<ul class="nav" id="side-menu">
					<?php foreach($listFuncions as $key=>$fn){ ?>
					<li>
						<a href="<?= Url::to(['/site/soap', 'fn'=>$fn]); ?>"><?= $fn ?></a>
					</li>
				<?php } ?>
				</ul>
			</div>
			<!-- /.sidebar-collapse -->
		</div>
		<!-- /.navbar-static-side -->
	</div>
	<div class="col-md-9">
		<?= $content ?>
	</div>
</div>
<?php $this->endContent(); ?>