<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
//print_r($infoClient); exit();

$promoApp = json_decode($model->detallepromocion, true);
if(!is_array($promoApp))
	$promoApp = [];
/*print "<pre>";
print_r($promoApp);
print "</pre>";*/
$total = 0;
$cantTotal = 0;
$descTotal = 0;

$cartlist = $cartList;
$desc = 0;
$tt=array_column($cartlist, "subtotal");
$ttds=array_sum(array_column($cartlist, "dsc"));
?>
<div class="pedido-view">

    <h1><?= Html::encode('Pedido: '.$this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
            //'id',
        [
            'label'=>'C&oacute;digo Cliente',
            'value'=>function($model){
                  return $model->user->otros;
             }
        ],
            [
				'label'=>'Cliente',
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
					//return $model->getStatus($model->estado);
					$pago = $model->getStatusPay();
					if($pago){
						$imgSrc = $pago->metodoPago==1?"pay_qrcode.png":"pay_khipu.png";
						$code = $pago->codigoPago;
						if($pago->estado==1){
							return "Pagado".", Código: ".$code." Método: ".Html::img(Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgSrc, ["style"=>"width: 40px;"]);
						}
						elseif ($pago->estado==0){
							$pay = new \backend\models\Pago;
							$infoPay = $pay->pagoSipVerify($pago);
							return "Pendiente".", Código: ".$code." Método: ".Html::img(Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgSrc, ["style"=>"width: 40px;"]);
						}
					}
					else{
						return "Pendiente";
					}
				},
				'format'=>'raw'
			],
			//'codigo_transac',
			[
				'attribute'=>'codigo_transac',
				'value'=>function($model){
				$pago = $model->getStatusPay();
				if($pago!==null && $pago->estado==1 && $model->codigo_transac==""){
					return Html::a('Enviar pedido al SAI', ['aprobar', 'id'=>$model->id], ['class'=>'btn btn-primary']);
				}
				return $model->codigo_transac;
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
					<th></th>
				</tr>
			</thead>
			<tbody>
        <?php
       
		foreach ( $cartlist as $key => $cart ) {
			$prod = \backend\models\Producto::findOne ( $cart["producto_id"] );
			// $precio = $prod->getPrecio($prod->id);
			$subtotal = $cart ['cantidad'] * $cart ['precio'];
			$total += $subtotal;
			$descTotal += $cart["dsc"];
			$cantTotal += $cart ['cantidad'];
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
							<td align="right"><?= $s1>0?number_format($b, 2, ',', '.').'%':'-' ?></td>
							<td  align="right">Bs.<?= number_format($subtotal, 2, ',', '.') ?></td>
				<?php } ?>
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
						<td align="right"><b>Bs.<?= number_format($descTotal, 2, ',', '.') ?></b></td>
					</tr>
			</tbody>
        </table>
	
	<div class="row">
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
	print $htmlResponse;
	?>
    </div>
</div>
<br/>
<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>

<?= $this->registerJs('
	$("#form_insert_websocket").submit(function(e){
		e.preventDefault();
		var url=$(this).attr("action");
		var datos=$(this).serialize();
		alert(datos);
		$.ajax({
			type: "POST",
			url: url,
			data: datos,
			success: function( response ) {
				console.log(response);
				//var jsonobj=JSON.parse(response);
				$.post("'.Url::to(["/pedido/checksend", "id"=>$model->id]).'",{codigo_transac:response.codews}, function(resp){
					alert(resp);
				});
			}
		});
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
); ?>