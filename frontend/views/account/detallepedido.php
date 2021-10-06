<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \backend\models\Pedido */
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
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

$this->title = 'Pedido realizado';
$this->params['breadcrumbs'][] = $this->title;

$promoApp = json_decode($model->detallepromocion, true);
if(!is_array($promoApp))
	$promoApp = [];
/*print "<pre>";
 print_r($response);
 print_r($cartlist);
 print "</pre>";*/

$cartlist = $cartList;
$total = array_sum(array_column($cartlist, "subtotal"));
$cantTotal = array_sum(array_column($cartlist, "q"));
$descTotal = $total;
$firstKey = array_key_first($cartlist);
if(isset($cartlist[$firstKey]["dsc"])){
	$descTotal = array_sum(array_column($cartlist, "dsc"));
}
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
    <h1><span class="glyphicon glyphicon-ok" style="color:#32ae51"></span> <?= Html::encode($this->title) ?></h1>
	<?= yii\widgets\DetailView::widget([
    'model' => $model,
    'attributes' => [
            //'id',
    		[
    			'label'=>'Código de Pedido',
    			'attribute'=>'codigo_transac',
    			'format'=>'raw'
    		],
            [
				'label'=>'Nombre de Cliente',
				'value'=> function($model){
					return $model->user->persona->first_name;
				}
			],
            //'pedido_id',
            //'codigo',
            'fecha_pedido',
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
						$a .= Html::a($imgQr, ["generarpago", "id"=>$model->id, "mt"=>1]);
						$a .= "&nbsp;&nbsp;";
						//$a .= Html::a($imgKp, ["generarpago", "id"=>$model->id, "mt"=>2]);
					}
					else {
						if($p->estado==0)
							$a .= Html::a('Pagar pedido', ["pagarpedido", "id"=>$model->id], ['class'=>'button button-sp', 'style'=>'padding:5px; border-radius: 8px; font-size:12px;']);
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
            'razon_social',
            'nit_ci',
            'direccion',
            //'direccion2',
            //'orden',
            //'medio',
    ],
    ]);
	?>
	
	<table class="table table-bordered table-hover">
			<thead>
				<tr style="background: #f5f5f5;">
					<th colspan="2">Producto</th>
					<th>Precio(Uni)</th>
					<th>Cant.</th>
					<th>Subtotal</th>
					<?php //if(isset($cartlist[$firstKey]["dsc"])){ ?>
					<th>Descuento</th>
					<th>%</th>
					<?php //} ?>
					<th>Total</th>
				</tr>
			</thead>
			<tbody>
        <?php
       
		foreach ( $cartlist as $key => $cart ) {
			$prod = \backend\models\Producto::findOne ( $cart["producto_id"] );
			?>
            <tr>
            	<td><img style="width:75px" data-toggle="tooltip" data-html="true" title="<img src='<?= $prod->getImage($prod->id) ?>' width='250px'>" src="<?= $prod->getImage($prod->id) ?>" alt="<?= $prod->nombre ?>" /></td>
				<td>					
					<p class="name" style="display: inline-grid;">
						<b><?= $prod->codigo ?></b><br />
						<?= $prod->nombre ?>
					</p>
				</td>
				<td>Bs.<?php
				$price = number_format($cart["precio"], 2, ',', '.');
				print $price ?>
				</td>
				<td><?= $cart['cantidad'] ?></td>
							
							<?php
							$b=0;
							$subt = 0;
							$subtotal = $cart["subtotal"];
							$s1 = 0;
							if(isset($cart["dsc"])){
								//print "*".$cart["dsc"];
								$s1 = $cart["subtotal"]-$cart["dsc"];
								$subt += $s1;
								$subtotal = $cart["dsc"];
								$a = $cart["subtotal"] - $cart["dsc"];
								$b = number_format(($a/$cart["subtotal"]*100), 0, ",", '.');
								//print 'Bs.<strike>'.$subtotal.'</strike></td><td align="right"><span class="subtotal"><b>Bs.'.$subt.' <br/>(-'.$b.'%)</b></span></td>';
							}
							//$subtotal = ;
							//$subtt = number_format($subtt, 2, ',', '.');
							?>
							<td align="right">
								Bs. <?= number_format($cart["subtotal"],2,",", ".") ?>
							</td>
							<td align="right"><span class="subtotal"><b><?= $s1>0?'Bs.'.number_format($s1, 2, ",", "."):'-' ?></b></span></td>
							<td align="right"><?= $s1>0?number_format($b, 2, ', ', '.').'%':'-' ?></td>
							<td  align="right">Bs.<?= number_format($subtotal, 2, ',', '.') ?></td>
					</tr>					
				<?php }
				?>
				<tr>
						<td colspan="3" align="right"><b>Total</b></td>
						<td><?= $cantTotal ?></td>
						<td align="right">Bs.<?= number_format($total, 2, ',', '.') ?></td>
						<td align="right"><?= $subt>0?'Bs.'.number_format($subt, 2, ",", "."):'-' ?></td>
						<td></td>
						<?php 
						/*if($descTotal>0){
							$total = number_format($total, 2, ',', '.');
							$descTotal = number_format($descTotal, 2, ',', '.');
							print 'Bs.<strike>'.$total.'</strike></td><td align="right"><span class="subtotal"><b>Bs.'.$descTotal.'</b></span></td>';
						}
						else
							print '<span class="subtotal">Bs.'.$total.'</span>';*/
						?>
						<td><b>Bs.<?= number_format($descTotal, 2, ',', '.') ?></b></td>
					</tr>
			</tbody>
        </table>
	
	
	<?php
	$htmlResponse = '';
	foreach ($promoApp as $key=>$promo) {
		if($promo['type']==1){
			$htmlResponse .= '<h4>'.$promo["message"].'</h4>';
			//$htmlResponse .= '<p><b><strike>'.$total.'</strike> ('.$promo['content'].')</b></p>';
		}
		if($promo['type']==3){
			$promoData = $promo['content'];
			/*$htmlResponse = '<h3>Por cumplir las condicones de la prmocion te regalamos</h3>';
			$htmlResponse .= '<p>'.$promoData['name'].'</p>';
			$htmlResponse .= '<p><img src="'.$promoData['banner'].'" width="200"/></p>';*/
			
			$htmlResponse .= '<h4>'.$promo["message"].' <b>Código: </b>'.$promoData["code"].'</h4>';
			$htmlResponse .= '<p>'.$promoData['name'].'</p>';
			$htmlResponse .= '<p><img src="'.$promoData['banner'].'" width="200"/></p>';
		}
		if($promo['type']==4){
			$promoData = $promo['content'];
			$htmlResponse = '<h3>Productos de Regalo</h3>';
			//$htmlResponse .='<label>Seleccione productos de su preferencia</label>';
			$htmlResponse .= '<table class="table" id="listProductoRegalo">
						<tr>
							<th>Nombre Producto</th>
							<th>Cantidad</th>
						</tr>';
			foreach ($promoData['listProductos'] as $idp => $cant) {
				$prod1 = \backend\models\Producto::findOne($idp);
				$htmlResponse .= '<tr>
							<td>'.$prod1->nombre.'</td>
							<td>'.$cant.'</td>
						</tr>';
			}
			$htmlResponse .= '</table>';
		}
	}
	$htmlResponse = '<div class="alert alert-info">'.$htmlResponse.'</div>';
	?>
	<div class="">
		<?= $htmlResponse ?>
    </div>
    <div class="panel panel-info">
		  	<div class="panel-heading"><b>Para cualquier consulta comunícate con nosotros</b></div>
		  	<div class="panel-body">
		  		<label>Teléfono:</label>
		    	<p><?= $un["phone"] ?></p>
		    	<label>Dirección:</label>
		    	<p><?= $un["address"] ?></p>
		  	</div>
		</div>
</div>