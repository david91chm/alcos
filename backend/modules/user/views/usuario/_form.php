<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */
/* @var $person backend\modules\user\models\Personas */
/* @var $form yii\widgets\ActiveForm */
$list=backend\modules\user\models\TypeUser::find()->where('name_tipo_user!="superadmin"')->all();
$listTypeUsers=[];
$listRadioButton=$model->getTipo_user()->getAccessConfig();
$this->registerJs('
	$(".btn_radio_check").focus(function(){
		$(\'.tab-pane\').removeClass(\'active\');
        $(\'#\' + $(this).data(\'tabd\')).addClass(\'active\');
		
		/*$(\'.tab-pane a[href="#\' + $(this).data("tabd") + \'"]\').tab(\'show\');
		alert($(this).data("tabd"));*/
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
//return $listRadioButton[$model->tipoUser->type_access];
$contentPermision=[];
foreach($list as $key=>$l){
	$listTypeUsers[$l['idtp']]=$l['name_tipo_user'].'<b></b>';
}
?>

<div class="user-form row">

    <?php $form = ActiveForm::begin(); ?>
	<div class="col-md-4">
		<?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'email')->textInput(['maxlength' => true]) ?>
		<?php /*$form->field($model, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
		<?= $form->field($model, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>''])*/ ?>
		<?= $form->field($model, 'status')->dropDownList([1=>'Activado', 0=>'Desactivado', 2=>'En espera'], ['disabled'=>true]) ?>
	</div>
	<div class="col-md-4">
	    
		<?= $form->field($person, 'first_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'last_name')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'phone')->textInput(['maxlength' => true]) ?>
		<?= $form->field($person, 'address')->textInput(['maxlength' => true]) ?>
		<?php /*$form->field($model, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
	
		<?= $form->field($model, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>''])*/ ?>
	</div>
	<div class="col-md-3">
		<?php $form->field($model, 'tipo_user')->textInput() ?>
		<?= $form->field($model, 'tipo_user')->radioList($listTypeUsers, [
			'item' => function($index, $label, $name, $checked, $value) use ($model) {
				$return = '<label class="modal-radio" style="display:block; font-weight:normal;">';
				$return .= '<input type="radio" class="btn_radio_check" data-tabd="tab_'.$value.'" name="' . $name . '" value="' . $value . '" '.($model->tipo_user===$value?'checked':'').' tabindex="3">';
				$return .= '<i></i>';
				$return .= '<span> ' . ($label) . '</span>';
				$return .= '</label>';
				$return .= '<div class="dropdown-menu" aria-labelledby="listPermisionss">sdd</div>';
				return $return;
			}
		]);  ?>
	</div>

    <div class="form-group col-md-12">
        <?= Html::submitButton(Yii::t('app', 'Guardar'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>