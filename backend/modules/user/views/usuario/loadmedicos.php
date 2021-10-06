<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm
?>
<div style="display: none">
    <?=yii\jui\DatePicker::widget ();?>
</div>
<?php
$this->registerJs ( '
	//alert();
	$("#window_modal").dialog({
			//title:"Activar Usuario",
			width:400,
			height:300,
			modal:true,
			open:function(){
				$(".ui-dialog-titlebar").hide();
			}
		});
	$( "#update_clientes" ).submit();
    ' );
$style = '
.alert{position:relative;padding:.75rem 1.25rem;margin-bottom:1rem;border:1px solid transparent;border-radius:.25rem}
.alert-primary{color:#004085;background-color:#cce5ff;border-color:#b8daff}
.alert-success{color:#155724;background-color:#d4edda;border-color:#c3e6cb}
#datos tr.selected td, #datos1 tr.selected td{
    background-color:#F9E6BD;
}
 ';
// print_r($listNoWeb); exit();
$this->registerCss ( $style );
$this->title = 'Actualizando datos';
$this->params ['breadcrumbs'] [] = $this->title;
?>
<div class="row">
	<div class="col-md-12 text-center">
		<h1><?=Html::encode ( $this->title )?></h1>
	</div>
	<div>
	<?php $form = ActiveForm::begin(['id' => 'update_clientes']); ?>
		<?= Html::hiddenInput('update', '') ?>
		<?php //Html::submitButton('Enviar', ['class'=>'btn btn-success']) ?>
    <?php ActiveForm::end(); ?>
	</div>
</div>

<div id="window_modal" style="display: none;">
	<div class="text-center">
	<br/><br/>
	<img alt="" src="<?= Yii::$app->request->baseUrl; ?>/media/loading.gif"> 
	<h3>Actualizando datos</h3>
	<p>Esto puede tardar unos minutos...</p>
	<br/><br/>
	</div>
</div>