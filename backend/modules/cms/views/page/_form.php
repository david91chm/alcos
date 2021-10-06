<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use backend\modules\cms\models\Layout;
use yii\web\View;

$ly=new Layout;

$this->registerJs('
    ', View::POS_READY,
    'my-button-handler'
);
?>
<div class="page-form">

    <?php $form = ActiveForm::begin(["id"=>"Page_form"]); ?>
	<div class="row">
		<div class="col-md-7">
			<?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>
			<?= $form->field($model, 'text_url')->textInput(['maxlength' => true]) ?>
			<?php $listLayout = \yii\helpers\ArrayHelper::map($ly->find()->all(), 'idly', 'nom_layout'); ?>
			<?= $form->field($model, 'layout_pag')->dropDownList($listLayout,['maxlength' => true]) ?>
		</div>
		<div class="col-md-12">
		</div>
		<div class="col-md-2">
		</div>
	</div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Crear') : Yii::t('app', 'Modificar'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>