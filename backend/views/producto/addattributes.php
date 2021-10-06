<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model backend\models\Producto */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="producto-form">

    <?php $form = ActiveForm::begin(['id' => 'atributos_prod-form']); ?>
	<?php
	$values=[];
	foreach($listAtributos as $key=>$at){
		$values[$at->id]=[];
	$attributesAdd=$model->getAtributesBusqueda($model->id, $at->id); ?>
	<div class="row" style="border-top:1px solid #ccc;">
		<div class="col-md-3">
			<label><?= $at->titulo ?></label><br/>
		</div>
		<div class="col-md-8">
		<?php if(count($attributesAdd)>0){
			$lines=[];
			foreach($attributesAdd as $k=>$atr){
				//$add.=$atr["descripcion"]."<br/>";
				$lines = json_decode($atr["descripcion"]);
				$lines=is_array($lines)?$lines:[];
			}
			foreach($lines as $key=>$a){
				print '<p><i class="fa fa-minus-circle delete_attr"></i> '.Html::textInput("attr[".$at->id."][]", $a, ['size'=>35, "maxlength"=>50])."</p>";
				
			}
		} ?>
		</div>
		<div class="col-md-1">
			<i class="fa fa-plus-circle add_attrs" id="<?= $at->id ?>"></i>
		</div>
	</div>
<?php }
	/*<div class="col-md-12">
		<?= Html::textInput('archivo' $model->)->textInput(['maxlength' => true]) ?>
	</div>*/
	?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
