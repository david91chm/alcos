<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \backend\models\Pedido */

$this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [[yii\web\View::POS_HEAD]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css", [
    'depends' => [\yii\bootstrap\BootstrapAsset::className()],
    //'media' => 'print',
], 'css-print-theme');
yii\web\View::registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
/*$listaDeptos=\backend\models\Lugar::find()->where("lugar_id=1")->all();
$listOptions=\yii\helpers\ArrayHelper::map($listaDeptos,'idl', 'nombre_l');*/

$this->title = 'Proceso de Compra';
$this->params['breadcrumbs'][] = $this->title;
$model=$pedido;
$user=Yii::$app->controller->user;
?>
<link rel="stylesheet" type="text/css" href="<?= Yii::$app->request->BaseUrl."/css/jquery-ui.css" ?>" />
<a href="<?= Url::to(['/account/cart']) ?>"><span class="glyphicon glyphicon-arrow-left"></span> Volver a Carrito de compras</a>
<div class="site-signup col-md-12" style="background: #e9e9e9; margin-top:20px;">
    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
    	<h1><span class="glyphicon glyphicon-paste"></span> Datos de Facturación</h1>
		<div class="row">
			<div class="col-md-8">
				<?php //$form->field($model, 'ciudad_id')->dropDownList($listOptions, ['prompt' => 'Seleccione']) ?>
				<?= $form->field($model, 'razon_social')->textInput(['value'=>$user->persona->razon_social]) ?>
			</div>
			<div class="col-md-4">
				<?= $form->field($model, 'nit_ci')->textInput(['maxlength' => true, 'value'=>$user->persona->doc_id]) ?>
				<?php //$form->field($model, 'para_fecha')->textInput(['value'=>Date("Y-m-d")]) ?>
			</div>
			<?php //print_r($cart); ?>
		</div>
		<h1><span class="glyphicon glyphicon-user"></span> Datos de entrega</h1>
		<div class="row">
			<div class="col-md-6">
				<?= $form->field($model, 'firstName')->textInput(['maxlength' => true, 'value'=>$user->persona->first_name]) ?>
			</div>
			<div class="col-md-6">
				<?= $form->field($model, 'lastName')->textInput(['maxlength' => true, 'value'=>$user->persona->last_name]) ?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-8">
				<?= $form->field($model, 'direccion')->textInput(['maxlength' => true, 'value'=>$user->persona->address]) ?>
			</div>
			<div class="col-md-4">
				<?= $form->field($model, 'email')->textInput(['maxlength' => true, 'value'=>$user->persona->email, 'readonly'=>true]) ?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-5">
				<?= $form->field($model, 'telefono')->textInput(['maxlength' => true, 'value'=>$user->persona->phone]) ?>
			</div>
			<div class="col-md-7">
				<?= $form->field($model, 'ciudad_id')->textInput(['maxlength' => true]) ?>
				<?php //$form->field($model, 'direccion2')->textInput(['maxlength' => true]) ?>
			</div>
		</div>
<br/>
	<div class="row">
		<div class="col-md-12">
		<?php
		//$ar = new \backend\models\ApiRest;
		//$data = $ar->loginSIP();
		//print_r($data);
		
		/*$token = $data["objeto"]["token"];
		$alias = "00000002";
		$alias = $model->getAliasId();
		$glosa = "Compra de productos (Producción)";
		$monto = "0.30";
		$fechaVnto = "11/05/2020";
		$moneda = "BOB";
		
		$imageQR = $ar->generarQr($token, $alias, $glosa, $monto, $fechaVnto, $moneda);
		print '<img src="data:image/png;base64, '.$imageQR.'" alt="No image" />';*/
		
		//$inhab = \backend\models\ApiRest::inhabilitarPago($token, $alias);
		?>
		</div>
		<div class="col-md-6">
			<label class="buttonPay" id="btnPayQr">
				<input type="radio" name="metodoPago" value="1" checked="checked"> Pagar con 
				<?= Html::img(Yii::$app->request->baseUrl."/media/pay_qrcode.png", ["width"=>50]) ?> $imple<br/>
			</label>
			<!--label class="buttonPay" id="btnPayKhipu">
				<input type="radio" name="metodoPago" value="2"> Pagar con 
				<?= Html::img(Yii::$app->request->baseUrl."/media/pay_khipu.png", ["width"=>50]) ?><br/>
			</label-->
			<br/><br/>
		</div>
		<div class="col-md-6" align="right">
			<?= Html::submitButton($validate===true? 'Continuar' : 'Confirmar compra', ['class' => 'button button-sp', 'id' => 'signup-button', 'disabled'=>false]) ?>
			 <?= Html::a('Volver al carrito', ['/account/cart'], ['class'=>'btn btn-primary', 'style'=>'border-radius: 50px; padding: 10px 25px;']) ?>
			<br/>&nbsp;
		</div>
	</div>

            <?php ActiveForm::end(); ?>
</div>
<br/>&nbsp;<br/>
<div class="panel panel-info">
		  	<div class="panel-heading"><b>Para cualquier consulta comunícate con nosotros</b></div>
		  	<div class="panel-body">
		  		<label>Teléfono:</label>
		    	<p><?= $un["phone"] ?></p>
		    	<label>Dirección:</label>
		    	<p><?= $un["address"] ?></p>
		  	</div>
		</div>
<?php
$this->registerJs('
	/*$("#pedido-para_fecha").datepicker({
		dateFormat:"yy-mm-dd"
	});*/
$(".buttonPay input").change(function(){
	$("#signup-button").prop("disabled", false);
});
	', yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<!--<script>
function HandleEventPDF()
  {
     var direccion;
     direccion = "http://dmc.conectica.bo/";
  //   direccion = "http://165.1.10.101:2005/temp/" + archivo;
     window.open(direccion, '' , 'fullscreen=no, scrollbars=yes, location = no, width=1018px, height=740px, top=0px, left=0px');
     return;
  }
 HandleEventPDF();
</script>-->
