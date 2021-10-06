<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
$this->title = 'Pagar Crédito';
$md = '';
if($pago->estado==1){
	$md = '
	setTimeout(function(){
		location.assign("'.Url::to(['detallepedido', 'id'=>$model->id]).'");
	}, 10000);
	';
}
$this->params ['breadcrumbs'] [] = [ 
	'label' => 'Pedidos',
	'url' => [ 
		'index'
	]
];
$md = '';
if($pago->estado==1){
	$md = '
	setTimeout(function(){
		location.assign("'.Url::to(['detallepago', 'id'=>$model->id]).'");
	}, 10000);
	';
}
$this->params ['breadcrumbs'] [] = $this->title;
$this->registerJs ( '
	'.$md.'
	setTimeout(function(){
		$(".alert-warning").hide("slow");
	}, 5000);
	var methodPay;
	$(".btncancel").click(function(){
		//$("#modalBody").html("Cargando...");
		$("#myModal").modal("show");
	});
	$("#btnConfirm").click(function(){
		$.post("'.Url::to(["/account/checkpay", "id"=>$model->id, "rnz"=>2]).'", {"'.Yii::$app->request->csrfParam.'": "'.Yii::$app->request->getCsrfToken().'"}, function(resp){
				//$("#myModal").modal("hide");
				if(resp.estado==0){
					if(resp.metodo==1){
						$("#modalBody").html(resp.desc);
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
			$.post("'.Url::to(["/account/checkpay", "id"=>$model->id, "rnz"=>2]).'", {"'.Yii::$app->request->csrfParam.'": "'.Yii::$app->request->getCsrfToken().'"}, function(resp){
				//$("#myModal").modal("hide");
				if(resp.estado==0){
					if(resp.metodo==1){
						$("#modalBody").html(resp.desc);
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
				checkPay();
				$("#myModal").modal("show");
				//console.log(resp);
			}, "json");
		}, 5000);
	}
	', yii\web\View::POS_READY, 'my-button-handler' );
$list = array_column($payItem, "monto");
$total = array_sum($list);
$listCxC = array_column($payItem, "nroCxC");
$nroCxC = implode(", ", $listCxC);
$listFac = array_column($payItem, "nroFac");
$nroFac = implode(", ", $listFac);
$listImptTt = array_column($payItem, "importeTotal");
$imptTt = array_sum($listImptTt);
$listSld = array_column($payItem, "saldoImporte");
$sldTt = array_sum($listSld);
?>
<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>
<div class="pedido-view">
	<h1><i class="fa fa-money"></i> <?= Html::encode('Pagar factura(s)') ?></h1>
	<div class="row">
		<div class="col-md-6">
			<?= yii\widgets\DetailView::widget([
    'model' => $model,
    'attributes' => [
            //'id',
            [
				'label'=>'Nombre de Cliente',
				'value'=> function($model){
					return $model->user->persona->first_name;
				}
			],
            //'pedido_id',
            //'codigo',
            [
            	'attribute'=>'fechaPago',
            	'label'=>'Fecha de pago'
            ],
            //'para_fecha',
            //'fecha_entrega',
			/*[
				'attribute'=>'estado',
				'value'=> function($model) {
					return $model->getStatus($model->estado);
				}
			],*/
            [
            	'label'=>'Cuenta(s)',
            	'value'=>function($model) use($nroCxC) {
            		return $nroCxC;
            	}
            ],
            [
            	'label'=>'Factura(s)',
            	'value'=>function($model) use($nroFac) {
            		return $nroFac;
            	}
            ],
            [
            	'label'=>'Importe total a pagar',
            	'value'=>function($model) use($total) {
            	return 'Bs. '.number_format($total, 2, ",", ".");
            	}
            ],		
            /*[
            	'label'=>'Saldo Importe',
            	'value'=>function($model) use($sldTt) {
            	return 'Bs. '.number_format($sldTt, 2, ",", ".");
            	}
            ],*/
            /*[
            	'label'=>'Total',
            	'value'=>function($model) use ($total) {
            		if($model->montoPago>0)
            			return '<strike>Bs. '.number_format($total, 2,",", ".").'</strike> <b>Bs. '.$model->montoPago.'</b>';
            		return 'Bs. '.number_format($total, 2, ",", ".");
            	},
            	'format'=>'raw'
			],*/
    ],
    ]);
	if($pago->estado==0 && $pago->metodoPago==1){ ?>
	<h4><b>Instrucciones de Pago QR - Simple</b></h4>
	<p class="text-left">1. Abra la aplicación móvil de su banco en su teléfono celular.</p>
	<p class="text-left">2. Seleccione en su aplicación móvil la forma de pago QR-SIMPLE.</p>
	<p class="text-left">3. Capture el código QR con la cámara de su teléfono.</p>
	<p class="text-left">4. En la aplicación movil de su banco confirme su pago.</p>
	<p class="text-left">5. Espere unos segundos y haga click en el botón : <b>"Verificar estado de pago"</b> para terminar.</p>
	<?php
	}//Html::a('Verificar estado de pago', ['', 'id'=>$model->id], ['class'=>'btn btn-primary']) ?>
	<?= $pago->estado==1?Html::a('Continuar', ['detallepago', 'id'=>$model->id], ['class'=>'btn', 'style'=>'background-color: #fdb913 !important; color: #fff; font-weight: bold; border: 2px solid #fdb913;']) : ''; ?>
		</div>
		<div class="col-md-6 text-center">
	<?php
	if($pago->estado==1){
		if($pago->metodoPago==1){
			$qrImg = Yii::$app->request->baseUrl."/media/qrPagado.png";
			$desc = "<img src=".$qrImg." alt=".$pago->glosa." />";
		}
		else {
			$desc = ' Pagado con '.Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>70]);
		}
	}
	else {
		$desc = '';
		if($pago->metodoPago==1){
			$fileName = ($pago->razonPago==1?"ped":"pay")."_".$pago->id.".jpg";
			$qrImg = Yii::$app->urlManagerFrontend->baseUrl."/media/pagosQR/".$fileName;
			//print $qrImg;
			$desc = '';
			$desc .= Html::img($qrImg);
			$desc .= '&nbsp;<br/><br/>'.Html::a('Verificar estado de pago', ['', 'id'=>$model->id, 'v'=>1], ['class'=>'btn btn-primary']);
			$desc .= '&nbsp; '.Html::button('Eliminar pago', ['class'=>'btn btn-danger btncancel']);
		}
		/*else {
			$payData = json_decode($pago->atributosPago, true);
			$desc = '<h3>Pagar con </h3>';
			$desc .= Html::a(Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>70]), $payData["payment_url"]);
		}*/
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
	        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
	        		<span aria-hidden="true">&times;</span>
	        	</button>
	        	<h4 class="modal-title" id="myModalLabel">Eliminar pago de factura</h4>
	      	</div>
	      	<div class="modal-body text-center" id="modalBody">
	      		<p class="alert alert-danger">¿Estás seguro de eliminar el pago de factura(s)?</p>
	      	</div>
	      	<br/>
	      	<div class="modal-footer">
	      		<?= Html::a('Aceptar', ['anular-pago', 'id'=>$model->id], ['class'=>'btn btn-danger']) ?>
	       	 	<button type="button" class="btn btn-default" data-dismiss="modal" aria-label="Close">Cancelar</button>
	      	</div>
	    </div>
	</div>
</div>