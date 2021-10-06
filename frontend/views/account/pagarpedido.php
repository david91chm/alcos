<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \backend\models\Pedido */
/* @var $pago \backend\models\Pago */
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [[yii\web\View::POS_HEAD]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [
    'depends' => [\yii\bootstrap\BootstrapAsset::className()],
    //'media' => 'print',
], 'css-print-theme');
yii\web\View::registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");
$md = '';
if($pago->estado==1){	
	$md = '
	setTimeout(function(){
		location.assign("'.Url::to(['detallepedido', 'id'=>$model->id]).'");
	}, 10000);
	';
}
$this->registerJs('
	'.$md.'
	setTimeout(function(){
		$(".alert-warning").hide("slow");
	}, 5000);

	$(".btncancel").click(function(){
		//$("#modalBody").html("Cargando...");
		$("#myModal").modal("show");
	});
	$("#btnConfirm").click(function(){
		//alert();
		$.post("'.Url::to(["/account/checkpay", "id"=>$model->id, "rnz"=>1]).'", {"'.Yii::$app->request->csrfParam.'": "'.Yii::$app->request->getCsrfToken().'"}, function(resp){
				//$("#myModal").modal("hide");
				if(resp.estado==0){
					if(resp.metodo==1){
						$("#modalBody").html(resp.desc);
						setTimeout(function(){
							window.location.assign(resp.dirUrl);
						}, 3000);
					}
					else if(metodo==2){
						window.location.assign(resp.payment_url);
					}
						
				}
				else if(resp.estado==1){
					$("#modalBody").html(resp.desc);
					setTimeout(function(){
						window.location.assign(resp.dirUrl);
					}, 3000);
				}
				//checkPay();
				$("#myModal").modal("show");
				//console.log(resp);
			}, "json");
	});
	function checkPay(){
		setTimeout(function(){
			$.post("'.Url::to(["/account/checkpay", "id"=>$model->id, "rnz"=>1]).'", {"'.Yii::$app->request->csrfParam.'": "'.Yii::$app->request->getCsrfToken().'"}, function(resp){
				//$("#myModal").modal("hide");
				if(resp.estado==0){
					if(resp.metodo==1){
						$("#modalBody").html(resp.desc);
					}
					else if(resp.metodo==2){
						window.location.assign(resp.payment_url);
					}
						
				}
				else if(resp.estado==1){
					$("#modalBody").html(resp.desc);
					setTimeout(function(){
						//window.location.assign(resp.dirUrl);
					}, 3000);
				}
				//checkPay();
				$("#myModal").modal("show");
			}, "json");
		}, 5000);
	}
', yii\web\View::POS_READY,
	'my-button-handler'
);

$this->title = 'Prodecer con el Pago';
$this->params['breadcrumbs'][] = $this->title;

/*$creditDisponible=$credit->lcmlcmapr-$credit->lcmlcmutb;
$checkIn=true;*/
?>
<style>
.alert-success.alert{
	margin-bottom: 0px;
	margin-top: -8px;
}
</style>
<div class="site-signup col-md-12" style="margin:auto; float:none; margin-top: -15px;">
<?php
$message = '';
if(isset(Yii::$app->session ["message"])){
	$message = Yii::$app->session ["message"];
	Yii::$app->session ["message"] = null;
	unset(Yii::$app->session ["message"]);
	switch ($model->estado) {
		case 0: $typeMsg = 'warning';
		break;
		case 1: $typeMsg = 'success';
		break;
		
		default: $typeMsg = 'warning';
		break;
	}
	$message = '<div id="messageText" class="alert alert-'.$typeMsg.'" role="alert"><b>'.$message.'</b></div>';
}
echo $message;
$total = $model->getTotal($model->id);
$totalPay = $model->getTotalPago($model->id);
?>
    <h1><i class="fa fa-money"></i> <?= Html::encode($this->title) ?></h1>
    <div class="row">
    <div class="col-md-6">
	<?= yii\widgets\DetailView::widget([
    'model' => $model,
    'attributes' => [
            //'id',
            [
				'label'=>'Cliente',
				'value'=> function($model){
					//return $model->user->persona->first_name;
            		return $model->user->persona->first_name . " " . $model->user->persona->last_name;
				}
			],
            //'pedido_id',
            //'codigo',
            'fecha_pedido',
            //'para_fecha',
            //'fecha_entrega',
			/*[
				'attribute'=>'estado',
				'value'=> function($model) {
					return $model->getStatus($model->estado);
				}
			],*/
            'razon_social',
            'nit_ci',
            'direccion',
            [
            	'label'=>'Total',
            	//''
            	'value'=>function() use($total, $totalPay) {
            		
            		if($total!=$totalPay)
            			return '<strike>Bs.'.number_format($total, 2, ',', '.').'</strike> <b>Bs.'.number_format($totalPay, 2, ',', '.').'</b>';
            			return 'Bs.'.number_format($total, 2, ',', '.');
            	},
            	'format'=>'raw'
            ]
            //'direccion2',
            //'orden',
            //'medio',
    ],
    ]);
	//$total = $model->getTotal($model->id);
	if($total!=$totalPay)
		$total = $totalPay;
	if($pago && $pago->estado==0 && $pago->metodoPago==1){
	?>
	<h4><b>Instrucciones de Pago QR - Simple</b></h4>
	<p class="text-left">1. Abra la aplicación móvil de su banco en su teléfono celular.</p>
	<p class="text-left">2. Seleccione en su aplicación móvil la forma de pago QR-SIMPLE.</p>
	<p class="text-left">3. Capture el código QR con la cámara de su teléfono.</p>
	<p class="text-left">4. En la aplicación movil de su banco confirme su pago.</p>
	<p class="text-left">5. Espere unos segundos y haga click en el botón : <b>"Verificar estado de pago"</b> para terminar.</p>
	<?php
	}
	//Html::a('Verificar estado de pago', ['', 'id'=>$model->id], ['class'=>'btn btn-primary']) ?>
	<?= $pago->estado==1?Html::a('Continuar', ['detallepedido', 'id'=>$model->id], ['class'=>'btn', 'style'=>'background-color: #fdb913 !important; color: #fff; font-weight: bold; border: 2px solid #fdb913;']) : ''; ?>
	</div>
	<div class="col-md-6 text-center">
	<?php
	if($pago->estado==1){
		if($pago->metodoPago==1){
			$qrImg = Yii::$app->request->baseUrl."/media/qrPagado.png";
			$desc = "<img src=".$qrImg." alt=".$pago->glosa." /><br>";
		}
		else {
			$desc = ' Pagado con '.Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>70]);
		}
	}
	else {
		if($pago->metodoPago==1){
			$fileName = ($pago->razonPago==1?"ped":"pay")."_".$pago->id.".jpg";
			$qrImg = Yii::$app->urlManagerFrontend->baseUrl."/media/pagosQR/".$fileName;
			//print $qrImg;
			//$desc = '<p>Ingrese a su aplicacion de pago y escanee el codigo QR, una vez cancelado presione el boton "Verificar Pago"</p>';
			$desc = '';
			$desc .= Html::img($qrImg);
			$desc .= '<br/><br/>'.Html::a('Verificar estado de pago', ['', 'id'=>$model->id, 'v'=>1], ['class'=>'btn btn-primary']);
			$desc .= '&nbsp; '.Html::button('Cancelar pago', ['class'=>'btn btn-danger btncancel']);
		}
		else {
			$payData = json_decode($pago->atributosPago, true);
			$desc = '<h3>Pagar con </h3>';
			$desc .= Html::a(Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>70]), $payData["payment_url"]);
		}
	}
	print $desc;
	?>
	</div>
	</div>
</div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
	    <div class="modal-content">
	      	<div class="modal-header">
	        	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        	<h4 class="modal-title" id="myModalLabel">Cancelar pago de pedido</h4>
	      	</div>
	      	<div class="modal-body text-center" id="modalBody">
	        	<p class="alert alert-danger">¿Estás seguro de cancelar el pago de pedido?</p>
	      	</div>
	      	<div class="modal-footer">
	       	 	<?= Html::a('Aceptar', ['anular-pedido', 'id'=>$model->id], ['class'=>'btn btn-danger']) ?>
	       	 	<button type="button" class="btn btn-default" data-dismiss="modal" aria-label="Close">Cancelar</button>
	      	</div>
	    </div>
	</div>
</div>