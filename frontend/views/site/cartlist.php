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
	$
	', yii\web\View::POS_READY,
    'my-button-handler'
);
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
<div class="container">
<div class="site-signup carrito" style="margin:auto; float:none;">
    <h1><?= Html::encode($this->title) ?></h1>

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
	<div class="descripcion">
	<?php foreach($cart as $key=>$cant){
	$prod=$producto->findOne($key);	
	$precio = $producto->getPrecio($prod->id);
	$subtotal=0;
	?>
	</div>
	<div class="row">
        <div class="col-lg-6">
			<div class="row">
				<div class="col-xs-12 col-lg-4">
					<img src="<?= $producto->getImage($prod->id) ?>" style="width:80%" alt="<?= $prod->nombre ?>" />
				</div>
				<div class="col-xs-12 col-lg-8" align="left">
					<b><?= $prod->codigo ?></b><br/>
					<?= $prod->nombre ?>
				</div>
			</div>
        </div>
        <div class="col-xs-4 col-lg-2">
			<?= $precio ?>
        </div>
        <div class="col-xs-4 col-lg-2">
			<!--<input type="text" id="spin1" class="quantity form-control" value="<?= $cant ?>" style="text-align: right; width: 50px; float: left;">-->
			<input type="number" class="countprod form-control" value="<?= $cant ?>" min="1" max="100" id="<?= $key ?>">
        </div>
        <div class="col-xs-4 col-lg-2">
			<?= ($cant*$precio) ?>
			<a href="<?= Url::to(["", "idpdel"=>$key]) ?>">Eliminar</a>
        </div>
    </div>
	<?php } ?><br/>
	<div class="row">
        <div class="col-xs-12 col-lg-12">
			<?= Html::a('Comprar Con Quipu', ['/account/checkout'], ['class'=>'button button-sp'])?>
			<?= Html::a('Comprar a Crédito', ['/account/cartlist'], ['class'=>'button button-sp'])?>
		</div>
	</div>
    <?php ActiveForm::end(); ?>
</div>
</div>