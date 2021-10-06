<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model backend\models\Producto */
/* @var $form yii\widgets\ActiveForm */
$arrHelp=new ArrayHelper;
$typesUser=\backend\modules\user\models\TypeUser::find()->andWhere(["!=", "idtp", 1])->all();
$listTypesUser=$arrHelp->map($typesUser, 'idtp', 'description');
?>

<div class="producto-form row">

    <?php $form = ActiveForm::begin(['id' => 'productoprecio-form']); ?>
	<input type="hidden" name="id" value="<?= $model->id ?>">
	<!--<div class="col-md-3">
	</div>-->
	<div class="col-md-8">
		<?= $form->field($model, 'type_user_idtp')->dropDownList($listTypesUser, ['prompt' => 'Seleccione', 'disabled'=>$model->id?true:false]) ?>
	</div>
	<div class="col-md-8">
		<?= $form->field($model, 'precio')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="col-md-8">
		<?= $form->field($model, 'tipo_moneda')->dropDownList($model->tipoMoneda) ?>
	</div>
	<div class="col-md-12">
	</div>
	<div class="col-md-6">
		<?php //$form->field($model, 'subclase_id')->textInput(['maxlength' => true]) ?>
	</div>

    <!--<div class="form-group" style='display:block'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>-->

<?php ActiveForm::end(); ?>

</div>