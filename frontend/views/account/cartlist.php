<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\SignupForm */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->title = 'Carrito de Compras';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('
	$.fn.spinner = function(options) {
         var defaults = {
             verticalButtons: true,
             max: 100,
             min: 0,
             checkButtons: true,
             stepUpdateRate: 100,
             step: 1,
             decimals: 0,
             upIcon: "glyphicon glyphicon-chevron-up",
             downIcon: "glyphicon glyphicon-chevron-down"
         };
         var settings = $.extend({}, defaults, options);

         function Spinner(el, options) {
             this._settings = options;
             this._value;
             this._element = (el instanceof jQuery) ? el : $(el);
             this._container;
             this.upButton;
             this.downButton;
             this._container;
             this._spinnerTimer;
             this._buttonsContainer;
             this._createContainer = function() {
                 if (this._element.closest(".spinner").length == 0) {
                     this._element.wrap(\'<div class="input-group spinner">\');                 }

                 this._container = this._element.closest(".spinner");
             };
             this._createButtons = function() {
                 this._buttonsContainer = $(\'<div class="input-group-btn-vertical" style="display:inline-block;">\');
                 this.upButton = $(\'<button class="" type="button"><i class="\' + this._settings.upIcon + \'"></i></button>\');
                 this.downButton = $(\'<button class="" type="button"><i class="\' + this._settings.downIcon + \'"></i></button>\');
                 this._buttonsContainer.append(this.upButton);
                 this._buttonsContainer.append(this.downButton);
                 this._container.append(this._buttonsContainer);
             };
             this._checkButtons = function() {
                 if (!this._settings.checkButtons) {
                     return;
                 }
                 if (this._element.val() < this._settings.max || this._settings.max == undefined) {
                     this.upButton.prop("disabled", false);
                 } else {
                     this.upButton.prop("disabled", true);
                 }
                 if (this._element.val() > this._settings.min || this._settings.min == undefined) {
                     this.downButton.prop("disabled", false);
                 } else {
                     this.downButton.prop("disabled", true);
                 }
             };
             this._triggerEvent = function(eventName){
                 this._element.trigger(eventName);
             },
             this._initEvents = function() {
                 var butoane = $(this.upButton).add(this.downButton);

                 butoane.mousedown((function(e) {
                     var btn = e.currentTarget;
                     this._stopSpinnerTimer();
                     this._checkValue();
                     if (btn == this.upButton.get(0)) {
                         this._increaseValue(this._settings.step);
                         this._spinnerTimer = setInterval((function() {
                             if (!this._increaseValue(this._settings.step)) {
                                 if (this._settings.checkButtons) {
                                     $(btn).prop("disabled", true);
                                 }
                                 this._stopSpinnerTimer();
                             }
                         }).bind(this), this._settings.stepUpdateRate);
                     } else {
                         this._increaseValue(-this._settings.step);
                         this._spinnerTimer = setInterval((function() {
                             if (!this._increaseValue(-this._settings.step)) {
                                 if (this._settings.checkButtons) {
                                     $(btn).prop("disabled", true);
                                 }
                                 this._stopSpinnerTimer();
                             }
                         }).bind(this), this._settings.stepUpdateRate);
                     }
                     this._checkButtons();
                 }).bind(this));
                 butoane.mouseup((function() {
                     this._stopSpinnerTimer();
                     this._triggerEvent("change");
                 }).bind(this));
                 butoane.mouseout((function() {
                     this._stopSpinnerTimer();
                     this._triggerEvent("change");
                 }).bind(this));
                 this._element.on("blur", (function() {
                     this._checkValue();
                     this._checkButtons();
                 }).bind(this));

                 this._element.on(\'keydown\', (function(event) {
                     var keyCode = event.keyCode || event.which;

                     this._stopSpinnerTimer();
                     this._checkValue();
                     if (keyCode === 38) {
                         this._increaseValue(this._settings.step);
                         this._spinnerTimer = setInterval((function() {
                             if (!this._increaseValue(this._settings.step)) {
                                 this._stopSpinnerTimer();
                             }
                         }).bind(this), this._settings.stepUpdateRate);
                         event.preventDefault();
                     }
                     else if (keyCode === 40) {
                         this._increaseValue(-this._settings.step);
                         this._spinnerTimer = setInterval((function() {
                             if (!this._increaseValue(-this._settings.step)) {
                                 this._stopSpinnerTimer();
                             }
                         }).bind(this), this._settings.stepUpdateRate);
                         event.preventDefault();
                     }
                 }).bind(this));
                 this._element.on(\'keyup\', (function(ev) {
                     this._stopSpinnerTimer();
                     this._checkButtons();
                     this._triggerEvent("change");
                 }).bind(this));
             };
             this._checkValue = function() {
                 var value = parseFloat(this._element.val());
                 if (isNaN(value)) {
                     (this._settings.min == undefined) ? this._element.val(0): this._element.val(this._settings.min);
                 } else {
                     if (value > this._settings.max && this._settings.max != undefined) {
                         this._element.val(this._settings.max)
                     }
                     if (value < this._settings.min && this._settings.min != undefined) {
                         this._element.val(this._settings.min)
                     }
                 }
             };
             this._stopSpinnerTimer = function() {
                 clearInterval(this._spinnerTimer);
             };
             this._roudValue = function(value) {
                 return (Math.round(value / settings.step) * settings.step).toFixed(settings.decimals);
             };
             this._increaseValue = function(value) {
                 if ((value > 0 && (this._settings.max == undefined || parseFloat(this._element.val()) < parseFloat(this._settings.max))) ||
                     (value < 0 && (this._settings.min == undefined || parseFloat(this._element.val()) > parseFloat(this._settings.min)))) {
                     this._value = this._roudValue(parseFloat(this._element.val()) + value);
                     this._element.val(this._value);
                     return true;
                 }
                 return false;
             }
             this.init = function() {
                 this._createContainer();
                 this._createButtons();
                 this._initEvents();
             };
             this.destroy = function() {
                 var container = this._element.closest(".spinner");
                 if (!(container.length > 0)) return;
                 var buttonsContainer = container.find(".input-group-btn-vertical");
                 buttonsContainer.remove();
                 this._element.unwrap();
                 console.log("destroy");
             }
         }
         this.each(function() {
             var spinner = new Spinner(this, settings);
             if (options && typeof(options) == \'string\') {
                 if (typeof spinner[options] == "function") {
                     spinner[options].call(spinner);
                 }
                 return;
             }
             spinner.init();
         });
         return this;
    };
	$(".quantity").spinner({min:1,max:100});
	$(".countprod").change(function(){
		//alert($(this).val());
		$.post("'.Url::to(["/site/cart"]).'", {idp:$(this).attr("id"), cant:$(this).val()}, function(d){
			if(d==1){
				location.reload();
			}
		});
	});
	', yii\web\View::POS_READY,
    'my-button-handler'
);
$user=Yii::$app->controller->user;
$creditDisponible=$credit->lcmlcmapr-$credit->lcmlcmutb;
$checkIn=true;
//print_r($cruta);
?>
<style>
	.input-group-btn-vertical button{
		font-size: 10px;
		padding: 0px 5px;
		color: #333;
		background-color: #fff;
		border-color: #ccc;
		border: 1px solid #ccc;
		display:inline-block;
		position:absolute;
		height:17px;
	}
	.input-group-btn-vertical button:first-child{
		margin-top: -16px;
		border-radius: 0px 4px 0px 0px;
	}
	.input-group-btn-vertical button:last-child{
		margin-top: 1px;
		margin-left: -0px;
		border-radius: 0px 0px 4px 0px;
	}
</style>
<div class="site-signup" style="margin:auto; float:none;">
    <h1><?= Html::encode($this->title) ?></h1>
    <h3>Crédito disponible: <?= $creditDisponible ?></h3>
	<?= $cvenresp->gbrescres." ".$user->otros." ".$cruta->gbarucrut ?>
	<?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

    <div class="row">
        <div class="col-lg-6">
			<h3>Producto</h3>
        </div>
        <div class="col-lg-2">
			<h3>Precio</h3>
        </div>
        <div class="col-lg-2">
			<h3>Cantidad</h3>
        </div>
        <div class="col-lg-2">
			<h3>Sub Total</h3>
        </div>
    </div>
	<?php
	$total=0;
	$cant=0;
	foreach($cart as $key=>$cant){
	$prod=$producto->findOne($key);	
	$precio = $producto->getPrecio($prod->id);
	$subtotal=$cant*$precio;
	$total+=$subtotal;
	
	$listData=[];
	$fn='Get_ProductStock';
	$soapcli = new \backend\models\SoapCli();
	
	$resultado = $soapcli->__soapCall($fn, ['parameters'=>['cven'=>$cvenresp->gbrescres, 'cart'=>$prod->short_code]]);
			$function=$fn."Result";
			//$datos=$resultado->Get_ProductsResult->any;
			$datos=$resultado->$function;
			print "Cantidad: ".$datos;
			/*$xml = simplexml_load_string($datos);
			//print_r($xml->NewDataSet);
			$listData=(array)$xml->NewDataSet;*/
		$checkIn=$datos<$cant?false:true;
	?>
	<div class="row">
        <div class="col-lg-6">
			<div class="row">
				<div class="col-lg-4">
					<img src="<?= $producto->getImage($prod->id) ?>" style="width:80%" alt="<?= $prod->nombre ?>" />
				</div>
				<div class="col-lg-8" align="left">
					<b><?= $prod->codigo ?></b><br/>
					<?= $prod->nombre." _ ".$prod->short_code ?>
				</div>
			</div>
        </div>
        <div class="col-lg-2">
			<?= $precio ?>
        </div>
        <div class="col-lg-2">
			<!--<input type="text" id="spin1" class="quantity form-control" value="<?= $cant ?>" style="text-align: right; width: 50px; float: left;">
			<input type="number" class="countprod form-control" value="<?= $cant ?>" min="1" max="100" id="<?= $key ?>">-->
			<p class="alert alert-<?= $cant<=$datos?'success':'danger'?>" title="<?= $cant<=$datos?'Inv. Existente':'No existe en el Inventario';?>"><?= $cant ?></p>
        </div>
        <div class="col-lg-2">
			<?= $subtotal ?>
        </div>
    </div>
	<?php } ?><br/>
	<div class="row">
        <div class="col-lg-6">
			<div class="row">
				<div class="col-lg-4">
				</div>
				<div class="col-lg-8" align="left">
				</div>
			</div>
        </div>
        <div class="col-lg-2">
        </div>
        <div class="col-lg-2">
			<!--<input type="text" id="spin1" class="quantity form-control" value="<?= $cant ?>" style="text-align: right; width: 50px; float: left;">-->
			<?= $cant ?>
        </div>
        <div class="col-lg-2">
			<?= $total ?>
        </div>
    </div>
	<!--<div class="row">
    </div>-->
	<div class="row">
        <div class="col-lg-12">
			<?php if($total<=$creditDisponible){ ?>
			<p></p>
			<?php }
			else{
			$checkIn=false;
			?>
			<p class="alert alert-danger">Crédito insuficiente para realizar el pedido</p>
			<?php } ?>
		</div>
        <div class="col-lg-12">
			<?= $checkIn?Html::a('Comprar Con Quipu', ['/account/checkout'], ['class'=>'button button-sp']):''?>
			<?= Html::a('Editar Carrito', ['/site/cart'], ['class'=>'button button-sp'])?>
		</div>
	</div>
    <?php ActiveForm::end(); ?>
</div>