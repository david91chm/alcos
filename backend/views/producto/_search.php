<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
$listClases=\backend\models\Clase::find()->all();
$listOptions=\yii\helpers\ArrayHelper::map($listClases, 'id', 'nombre');
/* @var $this yii\web\View */
/* @var $model backend\models\search\ProductoSearch */
/* @var $form yii\widgets\ActiveForm */
$model->receta=null;
$model->nuevo=null;
$model->muestra=null;
?>

<div class="producto-search">

    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

	<div class='col-xs-4'>
		<?= $form->field($model, 'codigo') ?>
	</div>
	<div class='col-xs-8'>
		<?= $form->field($model, 'nombre') ?>
	</div>

	<div class='col-xs-5'>
		<?= $form->field($model, 'receta')->dropDownList($model->getTipos(), ['prompt' => 'Seleccione']) ?>
	</div>
	<div class='col-xs-7'>
	<?= $form->field($model, 'clase_id')->dropDownList($listOptions, ['prompt' => 'Seleccione']) ?>
	</div>
	<div class='col-xs-12'>
		<?= $form->field($model, 'nuevo', ['options'=>['style'=>'display:inline-block;']])->checkBox(['uncheck'=> null]) ?>&nbsp;&nbsp;
		<?= $form->field($model, 'muestra', ['options'=>['style'=>'display:inline-block;']])->checkBox(['uncheck'=> null]) ?>&nbsp;&nbsp;
		<?= $form->field($model, 'publicar', ['options'=>['style'=>'display:inline-block;']])->checkBox(['uncheck'=> null]) ?>
	</div>


  <div class='col-xs-12'>  <?php // echo $form->field($model, 'subclase_id') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'orden') ?> </div>


    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
