<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \backend\models\Cobros */

$this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [[yii\web\View::POS_HEAD]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [
    'depends' => [\yii\bootstrap\BootstrapAsset::className()],
    //'media' => 'print',
], 'css-print-theme');
yii\web\View::registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");

$this->registerJs('
	setTimeout(function(){
		$("#messageText").hide("slow");
	}, 6000);
	', yii\web\View::POS_READY,
		'my-button-handler'
		);

$this->title = 'Detalles de pago';
$this->params['breadcrumbs'][] = $this->title;

$response = '[]';
/*print "<pre>";
print_r($response);
print_r($cartlist);
print "</pre>";*/
$total = 0;
$descTotal = 0;

$cartlist = $cartList;
//print_r($cartList);
$desc = 0;
/*$creditDisponible=$credit->lcmlcmapr-$credit->lcmlcmutb;
$checkIn=true;*/
?>
<link rel="stylesheet" type="text/css" href="<?= Yii::$app->request->BaseUrl."/css/jquery-ui.css" ?>" />
<div class="site-signup col-md-12" style="margin:auto; float:none;">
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
?>
    <h1><i class="fa fa-money"></i> <?= Html::encode($this->title) ?></h1>
	<?= yii\widgets\DetailView::widget([
    'model' => $model,
    'attributes' => [
            //'id',
            [
				'label'=>'Nombre de Cliente',
				'value'=> function($model){
					return $model->user->persona->razon_social;
				}
			],
            //'pedido_id',
            //'codigo',
            [
            	'attribute'=>'fechaPago',
            	'label'=>'Fecha de Pago'
            ],
            //'para_fecha',
            //'fecha_entrega',
			[
				'attribute'=>'estado',
				'value'=> function($model) {
					$status = $model->getStatus(true);
					$p = $model->getStatusPay();
					$a = "&nbsp;&nbsp;&nbsp;";
					if($p===null){
						$src = Yii::$app->urlManagerFrontend->baseUrl."/media/";
						$qr = "pay_qrcode.png";
						$kp = "pay_khipu.png";
						$a .= "Pagar con: ";
						$imgQr = Html::img($src.$qr, ["style"=>"width:40px;"]);
						$imgKp = Html::img($src.$kp, ["style"=>"width:40px;"]);
						$a .= Html::a($imgQr, ["pagardeuda", "id"=>$model->id, "mt"=>1]);
						$a .= "&nbsp;&nbsp;";
						//$a .= Html::a($imgKp, ["pagardeuda", "id"=>$model->id, "mt"=>2]);
					}
					else {
						if($p->estado==0)
							$a .= Html::a('Pagar pedido', ["pagar", "id"=>$model->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
					}
					return $status." ".$a;
					/*$pay = \backend\models\Pago::getPagoInfo($model->id, 1);
					 $btn = '';
					 if(isset($pay) && $pay->estado == 1)
					 $btn .= Html::button('Pagado', ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px; background-color: #888 !important;']);
					 else {
					 $btn .= ' '.Html::a('Pagar pedido', ['pagarpedido', 'id'=>$model->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
					 }
					 return $status.' '.$btn;*/
				},
				'format'=>'raw'
	    	],
			[
				'attribute'=>'codigoTransac',
				'value'=>function($model){
					return $model->codigoTransac;
				},
				/*'value'=>function($model){
					if ($model->estado==0) {
						//'Código de Transacción';
					}
					elseif ($model->estado == 1){
						return $model->codigo_transac." ".Html::a('Pagar pedido', ['payup', 'id'=>$model->id], ['class'=>'button button-sp']);
					}
					return $model->estado;
				},*/
				'format'=>'raw'
			],
            //'direccion2',
            //'orden',
            //'medio',
    ],
    ]);
	?>
	
	<table class="table table-bordered table-hover">
			<thead>
				<tr style="background: #f5f5f5;">
					<th>Cuenta</th>
					<th>Factura</th>
					<th>Importe Total</th>
					<th>SubTotal</th>
					<th>Saldo</th>
				</tr>
			</thead>
			<tbody>
        <?php
        $tpMon = 'Bs.';
        $saldoTotal = 0;
		foreach ( $cartlist as $key => $cart ) {
			// $precio = $prod->getPrecio($prod->id);
			$subtotal = $cart->monto;
			$total += $subtotal;
			$descTotal += $subtotal-($subtotal*$desc);
			$saldo = $cart->saldoImporte - $cart->monto;
			$saldoTotal += $saldo;
			?>
            <tr>
            	<td><?= $cart->nroCxC ?></td>
            	<td><?= $cart->nroFac ?></td>
            	<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->importeTotal, 2, ",", ".") ?></td>
            	<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->monto, 2, ",", ".") ?></td>
				<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($saldo, 2, ",", ".") ?></td>				
			</tr>					
				<?php }
				?>
				<tr>
					<td colspan="3" align="right"><b>Total Pagado</b></td>
					<td style="text-align: right;">
					<?php 
						if($desc>0){
							print '<strike>'.$total.'</strike> <span class="subtotal"><b>'.$descTotal.'</b></span>';
						}
						else
							print '<span class="subtotal">'.'<span style="float:left;">'.$tpMon.'</span>'.number_format($total, 2, ',', '.').'</span>';
						?>
					</td>
					<td style="text-align: right;"><span style="float:left;"></span></td>
				</tr>
			</tbody>
        </table>
	
	<div class="row">
		<div class="col-md-12 text-right">
			<?= Html::a("Imprimir comprobante", ['printpay', 'id'=>$model->id], ["class"=>"btn btn-primary", 'target'=>'_blank']) ?>
		</div>
    </div>
</div>