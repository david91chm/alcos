<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
$this->title = 'Pagos pendientes';
$this->params ['breadcrumbs'] [] = [ 
	'label' => 'Pedidos',
	'url' => [ 
		'index'
	]
];
$this->params ['breadcrumbs'] [] = $this->title;
$this->registerJs ( '
	var datapg = {};
	$(".btn_pagar").click(function(){
		datapg["nrocxc"] = $(this).data("nrocxc");
		datapg["saldo"] = $(this).data("saldo");
		datapg["total"] = $(this).data("total");
		console.log(datapg);
		$("#saldoTotal").val($(this).data("total"));
		$("#montoPago").val($(this).data("saldo"));
		//$("#montoPago").attr("max", $(this).data("total"));
        /*$("#window_pag").dialog({
			title:"Cancelar Credito",
			width:500,
			height:300,
			modal:true
		});*/
		$("#dModel").val($(this).val());
		$("#form-cobrosin").submit();
		/*setTimeout(function(){
			$("#form-cobrosin").submit();
		}, 100);*/
    });
	$("#btn_aceptar").click(function(){
		datapg["monto"] = $("#montoPago").val();
		datapg["_csrf-frontend"] = "'.Yii::$app->request->csrfToken.'";
		console.log(datapg);
		$.post("'.Url::to(['']).'", datapg, function(response){
			console.log(response);
			$("#window_pag").dialog("close");
		});
	});
	$(".checkPay").change(function(){
		if($(this).is(":checked")){
			//$(this).siblings().prop("disabled", false);
			//$(this).parent().parent().next().find("input:checkbox").prop("disabled", false);
			//alert($(".checkPay:checked").length);
		}
		else{
			//$(this).next().val("");
			//$(this).siblings().prop("disabled", true);
			//$(this).parent().parent().nextAll().find("input").prop("disabled", true);
			$(this).parent().parent().nextAll().find("input:checkbox").prop("checked", false);
		}

		var sumTotal = 0;
		$(".checkPay:checked").each(function(ind, elm){
			sumTotal += Number($(elm).val());
		});
		var tmin = sumTotal-Number($(this).val())+1;
		$("#sumTotal").val(sumTotal.toFixed(2));
		//$("#sumTotal").attr("min", tmin.toFixed(2));
		//$("#sumTotal").attr("max", sumTotal.toFixed(2));
		//alert(sumTotal+" - "+$(this).val()+" = "+tmin);

		if($(".checkPay:checked").length>0)
			$("#btn_onPay").prop("disabled", false);
		else
			$("#btn_onPay").prop("disabled", true);
	});
	$("#sumTotal").keyup(function(){
$(event.target).val(function(index, value) {
      return value.replace(/\D/g, "")
        .replace(/([0-9])([0-9]{2})$/, \'$1,$2\')
        .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
    });
		var total = $(this).data("max");
		total = Number(total);
		var montoIn = $(this).val();
		
		var regex = /^\d{1,3}(\.?\d{3})*(,\d{1,2})?$/
		if(regex.test(montoIn)){
			//$("#btn_onPay").prop("disabled", true);
			var montoIn = subtotal1 = montoIn.replace(".","");
			montoIn = subtotal1.replace(",",".");
			montoIn = Number(montoIn);
			var montoInto = montoIn;
			//alert(montoInto+" "+total);
			$("#tablepay > tbody > tr.items1").each(function(ind, elm){
				var monto = $(elm).find("td input.monto").val();
				monto = Number(monto);
				//alert("item: "+monto+" subtotal: "+subtotal1+" max: "+total+" conv: "+subtotal);
				if(montoIn>0){
					montoIn -= monto;
					$(elm).find("td i").attr("class", "fa fa-check");
					//$(elm).find("td input").prop("disabled", false);
					//$(elm).find("td input:checkbox").prop("checked", true);
				}
				else{
					$(elm).find("td i").attr("class", "");
					//$(elm).find("td input").prop("disabled", true);
					//$(elm).find("td input:checkbox").prop("checked", false);
				}
				//alert($(elm).find("td input:checkbox").val());
				//alert(monto+" "+subtotal);
			});
			
			if(montoInto>0 && montoInto<=total)
				$("#btn_onPay").prop("disabled", false);
			else
				$("#btn_onPay").prop("disabled", true);
		}
		else{
			$("#btn_onPay").prop("disabled", true);
		}

		
	});
	$(".metodoPago").change(function(){
		$("#btn_onPay").prop("disabled", false);
	});
/*$(document).on("submit", "#form-cobrosin", function(){
	var regex = /^\d{1,3}(\.?\d{3})*(,\d+)?$/
	var total = $("#sumTotal").val();
	alert(regex.test(total));
	return false;
});*/
	', yii\web\View::POS_READY, 'my-button-handler' );
?>
<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>
<div class="pedido-view">
	<h1><i class="fa fa-file-text-o" aria-hidden="true"></i>
	 <?= $this->title ?></h1>
	<?php $form = ActiveForm::begin(['id' => 'form-cobrosin', 'action'=>['pagar']]); ?>
	<table class="table condensed" id="tablepay">
		<thead>
			<tr>
				<th>Cuenta</th>
				<th>Factura</th>
				<th>Fecha de reg.</th>
				<th>Fecha de vnto</th>
				<th>Importe cuenta</th>				
				<th>Saldo</th>
				<th>Pagar</th>
			</tr>
		</thead>
		<tbody>
		<?php
		$items = [];
		if(isset($cobro) && $cobro->items)
			$items = array_column($cobro->items, "nroFac");
		$total = 0;
		$subtotal = 0;
		$tpMon = 'Bs.';
		$totalimpt = 0;
		foreach ($saldodeudor as $key=>$deuda){
			$pcs = false;
			if ($pago && $pago->estado==1) {
				$pcs = TRUE;
			}
			$total += $deuda['sald'];
			$totalimpt += $deuda['impt'];
			?>
			<tr class="items1">
				<td><?= $deuda['ncpg'] ?></td>
				<td><?= $deuda['nfac'] ?></td>
				<td><?= $deuda['freg'] ?></td>
				<td><?= $deuda['fvto'] ?></td>
				<td style="width: 15%; text-align: right"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($deuda['impt'], 2, ",", ".") ?></td>				
				<td style="width: 12%; text-align: right"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($deuda['sald'], 2, ",", ".") ?></td>
				<td>
					<input type="hidden" name="payItem[<?= $key ?>][ncpg]" value = "<?= $deuda['ncpg'] ?>" />
					<input type="hidden" name="payItem[<?= $key ?>][freg]" value = "<?= $deuda['freg'] ?>" />
					<input type="hidden" name="payItem[<?= $key ?>][fvto]" value = "<?= $deuda['fvto'] ?>" />
					<input type="hidden" name="payItem[<?= $key ?>][impt]" value = "<?= $deuda['impt'] ?>" />
					<input type="hidden" name="payItem[<?= $key ?>][sald]" value = "<?= $deuda['sald'] ?>" class="monto" />
					<input type="hidden" name="payItem[<?= $key ?>][nord]" value = "<?= $deuda['nord'] ?>" />
					<input type="hidden" name="payItem[<?= $key ?>][nfac]" value = "<?= $deuda['nfac'] ?>" />
					<!--<button class="btn_pagar" data-nrocxc="<?= $deuda['ncpg'] ?>"
						data-monto="" data-saldo="<?= $deuda['sald'] ?>"
						data-total="<?= $deuda['impt'] ?>" value = '<?= json_encode($deuda) ?>'>Pagar</button>-->
					<i class="fa fa-check" style="color:#32ae51"></i> <?= in_array($deuda["nfac"], $items) && $pcs?'En proceso':'' ?>
				</td>
			</tr>
		<?php } ?>
			<tr>
				<td colspan="4"><b>Total</b></td>
				<td style="width: 15%; text-align: right"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($totalimpt, 2, ",", ".") ?></td>				
				<td style="width: 12%; text-align: right"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($total, 2, ",", ".") ?></td>
				<td>
					
				</td>
			</tr>
		</tbody>
	</table>
	<?php
	$message = "";
	$dist = "";
	/*$dateval = \backend\models\ApiRest::sendPost ( 'service/date', '091f64c2a6934d1d48fc38a0b1a2e3cd' );
	$dateval = $dateval["response"];
	$datetoday = date("Y-m-d");
	$dateSai = substr($dateval, 0, 10);
	//$dateSai = '2020-10-15';
	if($datetoday<=$dateSai){
		print "HOY ".$datetoday." > SAI".$dateSai;
	}*/
	/*print_r($cobro);
	print "--------<br/>";
	print_r($pago); print "--------";*/
	$disabledbtn = false;
	if($total==0){
		$disabled = 'disabled'; }
	if($cobro && $cobro->estado==0){
		if($cobro->estado==0){
			$message = "<div class=\"alert alert-warning\">Tiene un pago en proceso en el sistema, por favor vuelva intentar más tarde.</div>";
		}
		if($pago && $pago->estado==0)
			$message = "<div class=\"alert alert-warning\">Tiene un pago pendiente en proceso, ver ".Html::a("aquí", ["pagar", "id"=>$cobro->id])."</div>";
		$dist = 'disabled';
		$disabledbtn = true;
	}
	if($total<=0){
		$dist = 'disabled';
		$disabledbtn = true;
	}
		
		//print $date1." ".$datetoday;
		?>
	<br/>
	<div class="row">
		<div class="col-md-12"><?= $message?$message:'' ?></div>
		<div class="col-md-7">
			<label class="buttonPay" id="btnPayQr">
				<input type="radio" name="metodoPago" value="1" class="metodoPago" checked="checked"> Pagar con 
				<?= Html::img(Yii::$app->request->baseUrl."/media/pay_qrcode.png", ["width"=>50]) ?> $imple<br/>
			</label>
			<!--label class="buttonPay" id="btnPayKhipu">
				<input type="radio" name="metodoPago" value="2" class="metodoPago"> Pagar con 
				<?= Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>50]) ?><br/>
			</label-->
		</div>
		<div class="col-md-5">
		<span style=""><b><?= $tpMon ?>&nbsp;&nbsp;</b></span>
		<input type="text" name="Total" value = "<?= number_format($total, 2, ",", ".") ?>" class="form-control" size="8" id="sumTotal" data-max="<?= $total ?>" style="width: 200px; display: inline; font-size: 20px; font-weight: bold; text-align: right" <?= $dist ?>/>
		&nbsp;&nbsp;<?= Html::submitButton("Pagar", ["class"=>"btn btn-primary", "disabled"=>$disabledbtn, "id"=>"btn_onPay", "style"=>"float:right; font-weight: bold; font-size: 18px; padding: 4px 20px"]) ?>
		<span id="total1"></span>
		</div>
	</div>
	<br/>&nbsp;<br/>
	<div class="panel panel-info">
		  	<div class="panel-heading"><b>DATOS DE CONTACTO</b></div>
		  	<div class="panel-body">
		  		<label>Teléfono:</label>
		    	<p><?= $un["phone"] ?></p>
		    	<label>Dirección:</label>
		    	<p><?= $un["address"] ?></p>
		  	</div>
		</div>
	
	<?php ActiveForm::end(); ?>
</div>
<br />
